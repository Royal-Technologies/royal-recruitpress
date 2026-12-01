jQuery(document).ready(function($) {
    if ($('#rrp-dashboard-stats-table').length) {
        $('#rrp-dashboard-stats-table').DataTable({
            order: [[ 2, "desc" ]],
            pageLength: 10,
            responsive: true,
            autoWidth: false,
            columnDefs: [
                { 
                    targets: 0, 
                    width: "90px",
                    className: 'dt-center'
                },
                { 
                    targets: 2, 
                    width: "100px",
                    className: 'dt-center'
                },
                { 
                    targets: 3, 
                    width: "200px",
                    orderable: false
                }
            ],
            language: {
                search: "Search Records:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    }
});