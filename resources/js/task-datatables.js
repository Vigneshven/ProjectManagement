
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

// task details

const drawer = document.querySelector('#task-drawer');
const overlay = document.querySelector('#task-drawer-overlay');
const closeDrawerButton = document.querySelector('#close-task-drawer');
const taskDetailsContent = document.querySelector('#task-details-content');
const taskCommentsList = document.querySelector('#task-comments-list');
const taskCommentsHeading = document.querySelector('#task-comments-heading');

function closeTaskDrawer() {
    drawer.classList.remove('open');
    overlay.classList.remove('open');
}

function openTaskDrawer() {
    drawer.classList.add('open');
    overlay.classList.add('open');
}

document.addEventListener('click', async (event) => {
    const button = event.target.closest('.task-details-btn');

    if(!button){
        return ;
    }

    const taskId = button.dataset.taskId;

    openTaskDrawer();

    taskDetailsContent.textContent='Loading task details...';
    taskCommentsList.textContent='';

    try{
        const response = await fetch(`/projects/${projectId}/tasks/${taskId}`, {
            headers: {
                Accept: 'application/json',
            },
        });
        if (!response.ok) {
            throw new Error('Unable to load task details.');
        }
        const result = await response.json();
        const task = result.data;

        const title = document.createElement('h3');
        title.textContent = task.title;

        const details = document.createElement('div');
        details.classList.add('task-detail-item');

        const description = document.createElement('p');
        description.textContent = `Description: ${task.description || 'No description available'}`;

        const status = document.createElement('p');
        status.textContent = `Status: ${task.status.replace('_', '-')
        .replace(/\b\w/g, (char) => char.toUpperCase())}`;

        const createdAt = document.createElement('p');
        createdAt.textContent = `Created At: ${task.created_at}`;

        details.append(description, status, createdAt);

        taskDetailsContent.replaceChildren(title, details);

        taskCommentsHeading.textContent = `Comments (${task.comments.length})`;

        if (task.comments.length === 0) {
            taskCommentsList.textContent = 'No comments yet.';
        }else{
            task.comments.forEach((comment) => {
                const commentItem = document.createElement('div');
                commentItem.classList.add('task-comment-item');

                const commentText = document.createElement('p');
                commentText.textContent = comment.comment;

                const commentDate = document.createElement('small');
                commentDate.textContent = comment.created_at;

                commentItem.append(commentText,commentDate);
                taskCommentsList.appendChild(commentItem);
            })
        }
    }catch(error){
        taskDetailsContent.textContent=error.message;
    }
})

closeDrawerButton.addEventListener('click',closeTaskDrawer);
overlay.addEventListener('click',closeTaskDrawer);

const addTaskModal = document.getElementById('add-task-modal-overlay');
const openAddTaskButton = document.getElementById('open-add-task-modal');
const closeAddTaskButton = document.getElementById('close-add-task-modal');
const cancelAddTaskButton = document.getElementById('cancel-add-task');
// add tasks form
const addTaskForm = document.getElementById('add-task-form');
const taskTitle = document.getElementById('task-title');
const taskTitleError = document.getElementById('task-title-error');

if (addTaskModal && openAddTaskButton && closeAddTaskButton && cancelAddTaskButton) {
    openAddTaskButton.addEventListener('click', () => {
        addTaskModal.classList.add('active');
        taskTitleError.textContent = '';
    });

    closeAddTaskButton.addEventListener('click', () => {
        addTaskModal.classList.remove('active');
    });

    cancelAddTaskButton.addEventListener('click', () => {
        addTaskModal.classList.remove('active');
    });

    addTaskModal.addEventListener('click', (event) => {
        if (event.target === addTaskModal) {
            addTaskModal.classList.remove('active');
        }
    });
}

// add task form 

addTaskForm.addEventListener('submit', (event) => {
    if (!taskTitle.value.trim()) {
        event.preventDefault();

        taskTitleError.textContent = 'Please enter a task title.';
        taskTitle.focus();

        return;
    }

    taskTitleError.textContent = '';
});

taskTitle.addEventListener('input', () => {
    if (taskTitle.value.trim()) {
        taskTitleError.textContent = '';
    }
});