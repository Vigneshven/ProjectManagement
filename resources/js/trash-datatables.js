import DataTable from 'datatables.net-dt';

document.addEventListener('DOMContentLoaded', () => {
    new DataTable('#trash-projects-table', {
        searching:false,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, 'desc']],
        language: {
           processing:"Loading projects...",
           emptyTable: 'No deleted projects found.',
           info:"Showing _START_ to _END_ of total projects",
           infoEmpty:"Showing 0 to 0 of 0 projects",
           lengthMenu:"Show _MENU_ projects",
           paginate:{
            previous:"Previous",
            next:"Next",
           }
        },
        columnDefs: [
            {
                orderable: false,
                targets: 4,
            },
        ],
    });
});