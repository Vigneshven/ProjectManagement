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