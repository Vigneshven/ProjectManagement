
const bulkTaskSection = document.getElementById('bulk-task-section');
const bulkTaskForm = document.getElementById('bulk-task-form');
const bulkTaskRow = document.getElementById('bulk-task-rows');
const bulkTaskTemplate = document.getElementById('bulk-task-row-template');

const addAnotherTaskBtn = document.getElementById('add-another-task');
const cancelBulkTaskBtn = document.getElementById('cancel-bulk-tasks');
const openBulkTasksButton = document.getElementById('open-bulk-tasks');

const closeBulkTaskBtn = document.getElementById('close-bulk-tasks');

let taskIndex = 0;

function addTaskRow() {
    const templateContent = bulkTaskTemplate.content.cloneNode(true);
    const taskRow = templateContent.querySelector('.bulk-task-row');

    taskRow.querySelectorAll('[name]').forEach((field) => {
        field.name = field.name.replace('__INDEX__', taskIndex);
    });

    bulkTaskRow.appendChild(templateContent);

    taskIndex++;
}

function clearBulkTaskErrors() {
    bulkTaskRow.querySelectorAll('.error-message').forEach((error) => {
        error.textContent = '';
    });
}

addAnotherTaskBtn.addEventListener('click', addTaskRow);

bulkTaskRow.addEventListener('click', (event) => {
    if (event.target.classList.contains('remove-task-row')) {
        event.target.closest('.bulk-task-row').remove();
    }
});

cancelBulkTaskBtn.addEventListener('click', () => {
    bulkTaskSection.hidden = true;
    clearBulkTaskErrors();
});
bulkTaskForm.addEventListener('submit', (event) => {
    const taskRows = bulkTaskRow.querySelectorAll('.bulk-task-row');

    if (taskRows.length === 0) {
        event.preventDefault();
        alert('Please add at least one task.');
        return;
    }

    let firstInvalidTitle = null;

    taskRows.forEach((row) => {
        const titleInput = row.querySelector('input[name$="[title]"]');
        const errorElement = titleInput.nextElementSibling;

        if (!titleInput.value.trim()) {
            errorElement.textContent = 'Please enter a task title.';

            if (!firstInvalidTitle) {
                firstInvalidTitle = titleInput;
            }
        } else {
            errorElement.textContent = '';
        }
    });

    if (firstInvalidTitle) {
        event.preventDefault();
        firstInvalidTitle.focus();
    }
});

openBulkTasksButton.addEventListener('click', () => {
    bulkTaskSection.hidden = false;
});

closeBulkTaskBtn.addEventListener('click', () => {
    bulkTaskSection.hidden = true;
    clearBulkTaskErrors();
});

bulkTaskSection.addEventListener('click', (event) => {
    if (event.target === bulkTaskSection) {
        bulkTaskSection.hidden = true;
        clearBulkTaskErrors();
    }
});

bulkTaskRow.addEventListener('input', (event) => {
    if (event.target.matches('input[name$="[title]"]')) {
        const errorElement = event.target.nextElementSibling;

        if (event.target.value.trim()) {
            errorElement.textContent = '';
        }
    }
});

addTaskRow();
