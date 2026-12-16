const editTaskModal = document.getElementById('edit-task-modal-overlay');
const editTaskForm = document.getElementById('edit-task-form');
const closeEditTaskButton = document.getElementById('close-edit-task-modal');
const cancelEditTaskButton = document.getElementById('cancel-edit-task');

const editTaskTitle = document.getElementById('edit-task-title');
const editTaskDescription = document.getElementById('edit-task-description');
const editTaskStatus = document.getElementById('edit-task-status');
const editTaskBudget = document.getElementById('edit-task-budget');

const tasksTable = document.getElementById('tasks-table');
const projectId = tasksTable.dataset.projectId;

const taskTitleError = document.getElementById('edit-task-title-error');

tasksTable.addEventListener('click', function (event) {
    const editButton = event.target.closest('.edit-task-btn');

    if (!editButton) {
        return;
    }

    editTaskTitle.value = editButton.dataset.title;
    editTaskDescription.value = editButton.dataset.description;
    editTaskStatus.value = editButton.dataset.status;
    editTaskBudget.value = editButton.dataset.budget;

    const taskId = editButton.dataset.taskId;

    editTaskForm.action = `/projects/${projectId}/tasks/${taskId}`;

    editTaskModal.classList.add('active');
    taskTitleError.textContent = '';
});

function closeEditTaskModal() {
    editTaskModal.classList.remove('active');
    editTaskForm.reset();
    taskTitleError.textContent = '';
}

closeEditTaskButton.addEventListener('click', closeEditTaskModal);
cancelEditTaskButton.addEventListener('click', closeEditTaskModal);

editTaskModal.addEventListener('click', function (event) {
    if (event.target === editTaskModal) {
        closeEditTaskModal();
    }
});


editTaskForm.addEventListener('submit', (event) => {
    if (!editTaskTitle.value.trim()) {
        event.preventDefault();

        taskTitleError.textContent = 'Please enter a task title.';
        editTaskTitle.focus();

        return;
    }

    taskTitleError.textContent = '';
});

editTaskTitle.addEventListener('input', () => {
    if (editTaskTitle.value.trim()) {
        taskTitleError.textContent = '';
    }
});
