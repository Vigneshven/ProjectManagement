import DataTable from 'datatables.net-dt';

const table = new DataTable('#projects-table', {
    processing: true,
    serverSide: true,
    searching:false,

    language:{
        processing:"Loading projects...",
        emptyTable:"No projects available",
        zeroRecords:"No matching projects found",
        info:"Showing _START_ to _END_ of total projects",
        infoEmpty:"Showing 0 to 0 of 0 projects",
        lengthMenu:"Show _MENU_ projects",
        paginate:{
            previous:"Previous",
            next:"Next",
        }
    },

    ajax:{
        url:'/projects-datatable',
        type:'GET',
        data:(request)=>{
            const name = document.querySelector("#name-search").value;
            const status = document.querySelector("#status-search").value;
            const startDate = document.querySelector("#start-date").value;
            const endDate = document.querySelector("#end-date").value;
            const taskFilter = document.querySelector("#task-filter").value;

            if(name){
                request.name = name;
            }
            if(status){
                request.status = status;
            }
            if(startDate){
                request.start_date = startDate;
            }
            if(endDate){
                request.end_date = endDate;
            }
            if(taskFilter){
                request.filter=taskFilter;
            }
        },
    },

    columns:[
        {data:'id',name:'id'},
        {data:'name',name:'name'},
        {data:'budget',name:'budget'},
        {data:'description',name:'description'},
        {data:'status',name:'status'},
        {data:'github_commit',name:'github_commit'},
        {data:'start_date',name:'start_date'},
        {data:'end_date',name:'end_date'},
        {data: 'tasks_exists',name: 'tasks_exists',searchable: false},
        {data: 'pending_tasks_exists',name: 'pending_tasks_exists',searchable: false},
        {data: 'completed_tasks_exists',name: 'completed_tasks_exists',searchable: false},
        {data: 'tasks_count', name: 'tasks_count', searchable: false },
        {data: 'pending_tasks_count', name: 'pending_tasks_count', searchable: false },
        {data: 'completed_tasks_count', name: 'completed_tasks_count', searchable: false },

        {data: 'tasks_sum_budget', name: 'tasks_sum_budget', searchable: false },
        {data: 'pending_tasks_budget', name: 'pending_tasks_budget', searchable: false },
        {data: 'completed_tasks_budget', name: 'completed_tasks_budget', searchable: false },

        {data: 'tasks_avg_budget', name: 'tasks_avg_budget', searchable: false },
        {data: 'pending_tasks_avg_budget', name: 'pending_tasks_avg_budget', searchable: false },
        {data: 'completed_tasks_avg_budget', name: 'completed_tasks_avg_budget', searchable: false },

        {data: 'tasks_min_budget', name: 'tasks_min_budget', searchable: false },
        {data: 'pending_tasks_min_budget', name: 'pending_tasks_min_budget', searchable: false },
        {data: 'completed_tasks_min_budget', name: 'completed_tasks_min_budget', searchable: false },

        {data: 'tasks_max_budget', name: 'tasks_max_budget', searchable: false },
        {data: 'pending_tasks_max_budget', name: 'pending_tasks_max_budget', searchable: false },
        {data: 'completed_tasks_max_budget', name: 'completed_tasks_max_budget', searchable: false },
        {data:'actions',name:'actions',orderable:false,searchable:false},
    ]
});
const startDateInput = document.querySelector("#start-date");
const endDateInput = document.querySelector("#end-date");

startDateInput.addEventListener('change', () => {
    const startDate = startDateInput.value;

    endDateInput.min = startDate;

    if (endDateInput.value && endDateInput.value < startDate) {
        endDateInput.value = '';
    }
});

endDateInput.addEventListener('change',()=>{
    startDateInput.max=endDateInput.value;
    if(startDateInput && startDateInput.value>endDateInput.value){
        startDateInput.value='';
    }
});

document.querySelector("#search-button").addEventListener('click',()=>{
    table.ajax.reload();
});

document.querySelector("#reset-button").addEventListener('click',()=>{
    document.querySelector("#name-search").value='';
    document.querySelector("#status-search").value='';
    document.querySelector("#start-date").value='';
    document.querySelector("#end-date").value='';
    document.querySelector("#task-filter").value = '';
    startDateInput.value = '';
    endDateInput.value = '';

    startDateInput.max = '';
    endDateInput.min = '';
    table.ajax.reload();
})
