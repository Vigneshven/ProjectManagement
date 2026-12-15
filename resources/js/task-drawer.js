const projectId = document.querySelector('#tasks-table').dataset.projectId;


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