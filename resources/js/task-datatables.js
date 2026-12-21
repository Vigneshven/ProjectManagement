
import DataTable from 'datatables.net-dt';

const projectId = document.querySelector('#tasks-table').dataset.projectId;

const table = new DataTable('#tasks-table', {
    processing: true,
    serverSide: true,
    searching:false,

    language:{
        processing:"Loading tasks...",
        emptyTable:"No tasks available",
        zeroRecords:"No matching tasks found",
        info:"Showing _START_ to _END_ of total tasks",
        infoEmpty:"Showing 0 to 0 of 0 tasks",
        lengthMenu:"Show _MENU_ task",
        paginate:{
            previous:"Previous",
            next:"Next",
        }
    },

    ajax: {
        url: `/projects/${projectId}/tasks-datatable`,
        type: 'GET',
        data:(request)=>{
            const title = document.querySelector("#title-search").value;
            const description = document.querySelector("#description-search").value;
            const status = document.querySelector("#status-search").value;
            const createdDate = document.querySelector("#created-date").value;

            if(title){
                request.title = title;
            }
            if(description){
                request.description = description;
            }
            if(status){
                request.status = status;
            }
            if(createdDate){
                request.created_at = createdDate;
            }
        },
    },

    columns: [
        { data: 'id', name: 'id' },
        { data: 'title', name: 'title' },
        { data: 'budget', name: 'budget',searchable: false },
        { data: 'description', name: 'description' },
        { data: 'status', name: 'status' },
        { data: 'created_at', name: 'created_at' },
        {data:'actions',name:'actions',orderable:false,searchable:false},
    ],
});

document.querySelector("#search-button").addEventListener('click',()=>{
    table.ajax.reload();
});

document.querySelector("#reset-button").addEventListener('click',()=>{
    document.querySelector("#title-search").value='';
    document.querySelector("#description-search").value='';
    document.querySelector("#status-search").value='';
    document.querySelector("#created-date").value='';

    table.ajax.reload();
})

document.addEventListener('task-comment-added', (event) => {
    const { taskId } = event.detail;

    console.log('Comment added to task:', taskId);

    table.ajax.reload(null, false);
});