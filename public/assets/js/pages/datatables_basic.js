/* ------------------------------------------------------------------------------
 *
 *  # Basic datatables
 *
 *  Code for datatable_basic.js page
 *
 * ---------------------------------------------------------------------------- */


// Setup module
// ------------------------------

const DatatableBasic = function () {


    //
    // Setup module components
    //

    // Basic Datatable examples
    const _componentDatatableBasic = function () {
        if (!$().DataTable) {
            console.warn('Warning - datatables.min.js is not loaded.');
            return;
        }

        // Setting datatable defaults
        $.extend($.fn.dataTable.defaults, {
            autoWidth: false,
            columnDefs: [{
                orderable: false,
                width: 100,
                targets: -1
            }],
            dom: '<"datatable-header"fl><"datatable-scroll"t><"datatable-footer"ip>',
            language: {
                search: '<span class="me-3">Filter:</span> <div class="form-control-feedback form-control-feedback-end flex-fill">_INPUT_<div class="form-control-feedback-icon"><i class="ph-magnifying-glass opacity-50"></i></div></div>',
                searchPlaceholder: 'Type to filter...',
                lengthMenu: '<span class="me-3">Show:</span> _MENU_',
                paginate: { 'first': 'First', 'last': 'Last', 'next': document.dir == "rtl" ? '&larr;' : '&rarr;', 'previous': document.dir == "rtl" ? '&rarr;' : '&larr;' }
            }
        });

        // Basic datatable
        $('.datatable-basic').each(function() {
            const tableId = $(this).attr('id');

            // Innovation module tables - order by Submitted Date (newest first)
            if (tableId === 'ideas-datatable' || tableId === 'basic-datatable1') {
                // Check which table based on context
                const hasSubmittedByColumn = $(this).find('thead th').length >= 8;
                const submittedDateIndex = hasSubmittedByColumn ? 6 : 5; // Adjust based on column count

                $(this).DataTable({
                    order: [[submittedDateIndex, 'desc']]
                });
            } else if (tableId === 'vetting-queue-datatable') {
                // Vetting Queue - order by Submitted Date (index 6)
                $(this).DataTable({
                    order: [[6, 'desc']]
                });
            } else if (tableId === 'implementation-pipeline-datatable') {
                // Implementation Pipeline - order by Submitted Date (index 5)
                $(this).DataTable({
                    order: [[5, 'desc']]
                });
            } else {
                // Default initialization for other tables
                $(this).DataTable();
            }
        });

        // Alternative pagination
        $('.datatable-pagination').DataTable({
            pagingType: "simple",
            language: {
                paginate: { 'next': document.dir == "rtl" ? 'Next &larr;' : 'Next &rarr;', 'previous': document.dir == "rtl" ? '&rarr; Prev' : '&larr; Prev' }
            }
        });

        // Datatable with saving state
        $('.datatable-save-state').DataTable({
            stateSave: true
        });

        // Scrollable datatable
        const table = $('.datatable-scroll-y').DataTable({
            autoWidth: true,
            scrollY: 300
        });

        // Resize scrollable table when sidebar width changes
        $('.sidebar-control').on('click', function () {
            table.columns.adjust().draw();
        });
    };


    //
    // Return objects assigned to module
    //

    return {
        init: function () {
            _componentDatatableBasic();
        }
    }
}();


// Initialize module
// ------------------------------

document.addEventListener('DOMContentLoaded', function () {
    DatatableBasic.init();
});
