<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:50', 'unique:users,nip'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:L,P'],
            'position' => ['nullable', 'string', 'max:100'],
            'domisili' => ['nullable', 'string', 'max:500'],
            'role' => ['required', 'in:admin,bk,staf_bk'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'nip.unique' => 'NIP ini sudah terdaftar di sistem.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = 'avatar_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/avatars'), $filename);
            $avatarPath = 'images/avatars/'.$filename;
        }

        // Kata sandi awal memakai nilai default (DAPAT diubah admin lewat form).
        $initialPassword = ($validated['password'] ?? null) ?: config('accounts.default_password');

        User::create([
            'nip' => $validated['nip'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'position' => $validated['position'] ?? null,
            'domisili' => $validated['domisili'] ?? null,
            'avatar' => $avatarPath,
            'password' => Hash::make($initialPassword),
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun untuk {$validated['name']} berhasil dibuat. Kata sandi awal: {$initialPassword}. Anjurkan pengguna untuk menggantinya setelah login.");
    }

    public function show(User $user): View
    {
        $user->load([
            'reportedViolations' => fn ($q) => $q->with(['student.schoolClass', 'category', 'validator'])->latest('violation_date'),
            'validatedViolations' => fn ($q) => $q->with(['student.schoolClass', 'category'])->latest('violation_date'),
            'counselingSessions' => fn ($q) => $q->with(['student.schoolClass'])->latest('counseling_date'),
        ]);

        $stats = [
            'total_reported' => $user->reportedViolations()->count(),
            'total_validated' => $user->validatedViolations()->count(),
            'total_counseling' => $user->counselingSessions()->count(),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:L,P'],
            'position' => ['nullable', 'string', 'max:100'],
            'domisili' => ['nullable', 'string', 'max:500'],
            'role' => ['required', 'in:admin,bk,staf_bk'],
            'is_active' => ['required', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = 'avatar_'.$user->id.'_'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/avatars'), $filename);
            $validated['avatar'] = 'images/avatars/'.$filename;
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $initialPassword = config('accounts.default_password');

        $user->update([
            'password' => Hash::make($initialPassword),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Kata sandi {$user->name} berhasil di-reset ke kata sandi awal: {$initialPassword}. Anjurkan pengguna untuk menggantinya setelah login.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $relatedCounts = [
            'laporan pelanggaran' => $user->reportedViolations()->count(),
            'validasi pelanggaran' => $user->validatedViolations()->count(),
            'catatan konseling' => $user->counselingSessions()->count(),
        ];

        $relatedCounts = array_filter($relatedCounts);

        if ($relatedCounts !== []) {
            $details = collect($relatedCounts)
                ->map(fn (int $count, string $label) => "{$count} {$label}")
                ->implode(', ');

            return back()->with('error', "Pengguna {$user->name} tidak dapat dihapus karena masih memiliki data terkait: {$details}. Nonaktifkan akun jika pengguna sudah tidak aktif.");
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$user->name} berhasil dihapus.");
    }
}
