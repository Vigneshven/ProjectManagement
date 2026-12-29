import DataTable from 'datatables.net-dt';

document.addEventListener('DOMContentLoaded', () => {
    new DataTable('#trash-projects-table', {
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, 'desc']],
        language: {
           emptyTable: 'No deleted projects found.'
        },
        columnDefs: [
            {
                orderable: false,
                targets: 4,
            },
        ],
    });
});