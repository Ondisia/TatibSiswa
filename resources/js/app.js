import $ from 'jquery';
import select2 from 'select2';
import Chart from 'chart.js/auto';

// Dipakai oleh skrip inline pada view (Chart.js & Select2).
window.$ = window.jQuery = $;

// select2 4.x mengekspor factory CommonJS; panggil secara eksplisit agar
// plugin terdaftar di jQuery yang sama dengan yang dipakai aplikasi.
select2(window, $);
window.Chart = Chart;

function initSelect2() {
    if (! window.jQuery || ! $.fn.select2) {
        return;
    }

    // Semua dropdown memakai pencarian Select2, bukan hanya student/filter.
    // Tambahkan data-no-select2 pada select yang ingin tetap native.
    $('select:not([data-no-select2])').each(function () {
        const $select = $(this);

        if ($select.data('select2')) {
            return;
        }

        const emptyOption = $select.find('option[value=""]').first();
        const compact = $select.data('select2Size') === 'sm'
            || $select.hasClass('text-xs')
            || $select.hasClass('py-2');

        $select.select2({
            width: '100%',
            allowClear: emptyOption.length > 0,
            placeholder: $select.data('placeholder') || emptyOption.text() || 'Cari dan pilih...',
            minimumResultsForSearch: 0,
            selectionCssClass: compact ? 'select2-selection--compact' : '',
            language: {
                noResults: () => 'Data tidak ditemukan',
                searching: () => 'Mencari...',
                inputTooShort: () => 'Ketik untuk mencari...',
                removalTemplate: () => '&times;',
            },
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSelect2);
} else {
    initSelect2();
}
