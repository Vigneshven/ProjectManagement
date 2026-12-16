const deleteTaskModal = document.getElementById('delete-task-modal-overlay');
const deleteTaskForm = document.getElementById('delete-task-form');

const closeDeleteTaskButton = document.getElementById('close-delete-task-modal');
const cancelDeleteTaskButton = document.getElementById('cancel-delete-task');

const deleteTaskTitle = document.getElementById('delete-task-title');


const tasksTable = document.getElementById('tasks-table');
const projectId = tasksTable.dataset.projectId;

tasksTable.addEventListener('click',function(event){

    const deleteButton = event.target.closest('.delete-task-btn');

    if(!deleteButton){
        return;
    }

    const taskId = deleteButton.dataset.taskId;
    const taskTitle = deleteButton.dataset.taskTitle;

    deleteTaskTitle.textContent=taskTitle;

    deleteTaskForm.action = `/projects/${projectId}/tasks/${taskId}`;

    deleteTaskModal.classList.add('active');

})

function closeDeleteTaskModal() {
    deleteTaskModal.classList.remove('active');
    deleteTaskForm.reset();
    deleteTaskTitle.textContent = '';
}

closeDeleteTaskButton.addEventListener('click', closeDeleteTaskModal);
cancelDeleteTaskButton.addEventListener('click', closeDeleteTaskModal);

deleteTaskModal.addEventListener('click', function (event) {
    if (event.target === deleteTaskModal) {
        closeDeleteTaskModal();
    }
});