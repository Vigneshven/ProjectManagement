const projectId = document.querySelector("#tasks-table").dataset.projectId;

const drawer = document.querySelector("#task-drawer");
const overlay = document.querySelector("#task-drawer-overlay");
const closeDrawerButton = document.querySelector("#close-task-drawer");
const taskDetailsContent = document.querySelector("#task-details-content");
const taskCommentsList = document.querySelector("#task-comments-list");
const taskCommentsHeading = document.querySelector("#task-comments-heading");

// Comments
const taskCommentForm = document.querySelector("#task-comment-form");
const taskCommentInput = document.querySelector("#task-comment-input");
const taskCommentError = document.querySelector("#task-comment-error");

// GitHub
const taskGithubSection = document.querySelector("#task-github-section");
const taskGithubBranch = document.querySelector("#task-github-branch");

const createGithubBranchButton = document.querySelector(
    "#create-github-branch",
);

const taskGithubCommitsList = document.querySelector(
    "#task-github-commits-list",
);

const linkGithubBranchButton = document.querySelector("#link-github-branch");

const linkGithubBranchContainer = document.querySelector(
    "#link-github-branch-container",
);

const unlinkGithubBranchButton = document.createElement("button");

unlinkGithubBranchButton.id = "unlink-github-branch";
unlinkGithubBranchButton.textContent = "Unlink Branch";
unlinkGithubBranchButton.hidden = true;

taskGithubSection.appendChild(unlinkGithubBranchButton);

const existingGithubBranchSelect = document.querySelector(
    "#existing-github-branch",
);

const confirmLinkGithubBranchButton = document.querySelector(
    "#confirm-link-github-branch",
);

let currentTaskId = null;
let currentTaskChannel = null;
let currentTaskPresence = null;
let typingTimeout = null;

const currentUserId = Number(taskCommentForm.dataset.userId);

// Close task drawer
function closeTaskDrawer() {
    drawer.classList.remove("open");
    overlay.classList.remove("open");

    if (currentTaskChannel) {
        window.Echo.leave(currentTaskChannel);
        currentTaskChannel = null;
        currentTaskPresence = null;
    }

    currentTaskId = null;
}

// Open task drawer
function openTaskDrawer() {
    drawer.classList.add("open");
    overlay.classList.add("open");
}

// Render comments
function renderComment(comment) {
    if (taskCommentsList.querySelector(`[data-comment-id="${comment.id}"]`)) {
        return;
    }

    const commentItem = document.createElement("div");
    commentItem.classList.add("task-comment-item");
    commentItem.dataset.commentId = comment.id;

    const creatorText = document.createElement("small");

    creatorText.textContent =
        Number(comment.user_id) === currentUserId
            ? "You"
            : comment.user_name || "Unknown";

    const commentText = document.createElement("p");
    commentText.textContent = comment.comment;

    const commentDate = document.createElement("small");
    commentDate.textContent = comment.created_at;

    commentItem.append(creatorText, commentText, commentDate);

    if (taskCommentsList.textContent === "No comments yet.") {
        taskCommentsList.replaceChildren();
    }

    taskCommentsList.appendChild(commentItem);

    const commentCount =
        taskCommentsList.querySelectorAll(".task-comment-item").length;

    taskCommentsHeading.textContent = `Activity & Comments (${commentCount})`;
}

// Join task channels
function joinTaskChannel(taskId) {
    if (!window.Echo) {
        return;
    }

    if (currentTaskChannel) {
        window.Echo.leave(currentTaskChannel);
    }

    currentTaskChannel = `tasks.${taskId}`;

    // Presence channel: typing and comments
    currentTaskPresence = window.Echo.join(currentTaskChannel);

    currentTaskPresence
        .listenForWhisper("typing", (event) => {
            const typingIndicator = document.querySelector("#typing-indicator");

            typingIndicator.textContent = `${event.name} is typing...`;

            clearTimeout(typingTimeout);

            typingTimeout = setTimeout(() => {
                typingIndicator.textContent = "";
                typingTimeout = null;
            }, 2000);
        })
        .listen(".task.comment.added", (event) => {
            renderComment(event.comment);
        });

    // Private channel: GitHub push events
    window.Echo.private(currentTaskChannel).listen(
        ".github.push.received",
        (event) => {
            console.log("GitHub push received:", event);

            if (Number(event.task_id) === Number(currentTaskId)) {
                renderGithubCommits(event.commits, true);
            }
        },
    );
}

// Load task details
document.addEventListener("click", async (event) => {
    const button = event.target.closest(".task-details-btn");

    if (!button) {
        return;
    }

    const taskId = button.dataset.taskId;

    currentTaskId = taskId;

    openTaskDrawer();

    try {
        joinTaskChannel(taskId);
    } catch (error) {
        console.warn("Realtime task channel unavailable:", error);
    }

    taskDetailsContent.textContent = "Loading task details...";
    taskCommentsList.textContent = "";

    try {
        const response = await fetch(`/projects/${projectId}/tasks/${taskId}`, {
            headers: {
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error("Unable to load task details.");
        }

        const result = await response.json();
        const task = result.data;

        // GitHub section
        taskGithubSection.hidden = false;

        if (task.github_branch) {
            const branchText = document.createElement("p");
            branchText.textContent = `Branch: ${task.github_branch}`;

            taskGithubBranch.replaceChildren(branchText);

            createGithubBranchButton.hidden = true;
            linkGithubBranchButton.hidden = true;
            unlinkGithubBranchButton.hidden = false;

            linkGithubBranchContainer.hidden = true;

            renderGithubCommits(task.commits);
        } else {
            taskGithubBranch.textContent = "No branch linked yet.";

            createGithubBranchButton.hidden = false;
            linkGithubBranchButton.hidden = false;
            unlinkGithubBranchButton.hidden = true;

            linkGithubBranchContainer.hidden = true;

            renderGithubCommits([]);
        }

        // Task details
        const title = document.createElement("h3");
        title.textContent = task.title;

        const details = document.createElement("div");
        details.classList.add("task-detail-item");

        const description = document.createElement("p");

        description.textContent = `Description: ${
            task.description || "No description available"
        }`;

        const status = document.createElement("p");

        status.textContent = `Status: ${task.status
            .replace("_", "-")
            .replace(/\b\w/g, (char) => char.toUpperCase())}`;

        const createdAt = document.createElement("p");
        createdAt.textContent = `Created At: ${task.created_at}`;

        details.append(description, status, createdAt);

        taskDetailsContent.replaceChildren(title, details);

        // Comments
        taskCommentsHeading.textContent = `Comments (${task.comments.length})`;

        if (task.comments.length === 0) {
            taskCommentsList.textContent = "No comments yet.";
        } else {
            task.comments.forEach(renderComment);
        }
    } catch (error) {
        taskDetailsContent.textContent = error.message;
    }
});

// Submit task comment
taskCommentForm.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (!currentTaskId) {
        return;
    }

    taskCommentError.textContent = "";

    const comment = taskCommentInput.value.trim();

    if (!comment) {
        taskCommentError.textContent = "Please enter a comment.";
        return;
    }

    try {
        const response = await fetch(
            `/projects/${projectId}/tasks/${currentTaskId}/comments`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                    "X-XSRF-TOKEN": decodeURIComponent(
                        document.cookie
                            .split("; ")
                            .find((row) => row.startsWith("XSRF-TOKEN="))
                            ?.split("=")[1] || "",
                    ),
                },
                body: JSON.stringify({ comment }),
            },
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Unable to add comment");
        }

        taskCommentInput.value = "";

        const savedComment = result.data;

        renderComment(savedComment);

        document.dispatchEvent(
            new CustomEvent("task-comment-added", {
                detail: {
                    taskId: currentTaskId,
                },
            }),
        );
    } catch (error) {
        taskCommentError.textContent = error.message;
    }
});

// Typing indicator
taskCommentInput.addEventListener("input", () => {
    if (!currentTaskPresence) {
        return;
    }

    currentTaskPresence.whisper("typing", {
        name: taskCommentForm.dataset.userName,
    });
});

// Render GitHub commits
function renderGithubCommits(commits, append = false) {
    if (!append) {
        taskGithubCommitsList.replaceChildren();
    }

    if (!commits || commits.length === 0) {
        if (!taskGithubCommitsList.children.length) {
            taskGithubCommitsList.textContent = "No commits available.";
        }

        return;
    }

    commits.forEach((commit) => {
        // Avoid duplicate commits
        if (
            taskGithubCommitsList.querySelector(
                `[data-commit-sha="${commit.sha}"]`,
            )
        ) {
            return;
        }

        const item = document.createElement("div");
        item.classList.add("github-commit-item");
        item.dataset.commitSha = commit.sha;

        const message = document.createElement("p");
        message.textContent = commit.message || "No commit message";

        const author = document.createElement("small");
        author.textContent = `By ${commit.author || "Unknown"}`;

        const date = document.createElement("small");

        date.textContent =
            commit.date || commit.timestamp
                ? new Date(commit.date || commit.timestamp).toLocaleString()
                : "Unknown date";

        const link = document.createElement("a");

        if (commit.url) {
            link.href = commit.url;
            link.target = "_blank";
            link.rel = "noopener noreferrer";
        }

        link.textContent = commit.sha || "Unknown SHA";

        item.append(message, author, date, link);

        taskGithubCommitsList.appendChild(item);
    });
}

// Create GitHub branch
createGithubBranchButton.addEventListener("click", async () => {
    if (!currentTaskId) {
        return;
    }

    const branchName = prompt(
        "Enter branch name:",
        `feature/task-${currentTaskId}`,
    );

    if (!branchName || !branchName.trim()) {
        return;
    }

    const baseBranch = prompt("Enter base branch:", "main");

    if (!baseBranch || !baseBranch.trim()) {
        return;
    }

    createGithubBranchButton.disabled = true;
    createGithubBranchButton.textContent = "Creating branch...";

    try {
        const response = await fetch(
            `/projects/${projectId}/tasks/${currentTaskId}/github-branch`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                    "X-XSRF-TOKEN": decodeURIComponent(
                        document.cookie
                            .split("; ")
                            .find((row) => row.startsWith("XSRF-TOKEN="))
                            ?.split("=")[1] || "",
                    ),
                },
                body: JSON.stringify({
                    branch_name: branchName.trim(),
                    base_branch: baseBranch.trim(),
                }),
            },
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || "Unable to create GitHub branch.",
            );
        }

        const branchText = document.createElement("p");
        branchText.textContent = `Branch: ${result.data.branch}`;

        taskGithubBranch.replaceChildren(branchText);

        createGithubBranchButton.hidden = true;
        linkGithubBranchButton.hidden = true;
        unlinkGithubBranchButton.hidden = false;
        linkGithubBranchContainer.hidden = true;

        renderGithubCommits([]);

        alert(result.message);
    } catch (error) {
        alert(error.message);
    } finally {
        createGithubBranchButton.disabled = false;
        createGithubBranchButton.textContent = "Create GitHub Branch";
    }
});

// Fetch existing GitHub branches
linkGithubBranchButton.addEventListener("click", async () => {
    try {
        const response = await fetch(`/projects/${projectId}/github-branches`);

        const result = await response.json();

        if (!response.ok) {
            alert(result.message || "Unable to fetch branches.");
            return;
        }

        if (!result.branches.length) {
            alert("No branches found.");
            return;
        }

        existingGithubBranchSelect.replaceChildren();

        const defaultOption = document.createElement("option");
        defaultOption.value = "";
        defaultOption.textContent = "Choose a branch";

        existingGithubBranchSelect.appendChild(defaultOption);

        result.branches.forEach((branch) => {
            const option = document.createElement("option");

            option.value = branch;
            option.textContent = branch;

            existingGithubBranchSelect.appendChild(option);
        });

        linkGithubBranchContainer.hidden = false;
    } catch (error) {
        console.error("Error fetching GitHub branches:", error);
        alert("Something went wrong while fetching branches.");
    }
});

// Unlink GitHub branch
unlinkGithubBranchButton.addEventListener("click", async () => {
    if (!currentTaskId) {
        return;
    }

    const confirmed = confirm(
        "Are you sure you want to unlink this GitHub branch from the task?",
    );

    if (!confirmed) {
        return;
    }

    try {
        const response = await fetch(
            `/projects/${projectId}/tasks/${currentTaskId}/github-branch`,
            {
                method: "DELETE",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                    "X-XSRF-TOKEN": decodeURIComponent(
                        document.cookie
                            .split("; ")
                            .find((row) => row.startsWith("XSRF-TOKEN="))
                            ?.split("=")[1] || "",
                    ),
                },
            },
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Unable to unlink branch.");
        }

        taskGithubBranch.textContent = "No branch linked yet.";

        renderGithubCommits([]);

        unlinkGithubBranchButton.hidden = true;
        createGithubBranchButton.hidden = false;
        linkGithubBranchButton.hidden = false;
        linkGithubBranchContainer.hidden = true;

        alert(result.message);
    } catch (error) {
        alert(error.message);
    }
});

// Link existing GitHub branch
confirmLinkGithubBranchButton.addEventListener("click", async () => {
    const branchName = existingGithubBranchSelect.value;

    if (!branchName) {
        alert("Please select a branch.");
        return;
    }

    if (!currentTaskId) {
        return;
    }

    try {
        const response = await fetch(
            `/projects/${projectId}/tasks/${currentTaskId}/github-branch/link`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-XSRF-TOKEN": decodeURIComponent(
                        document.cookie
                            .split("; ")
                            .find((row) => row.startsWith("XSRF-TOKEN="))
                            ?.split("=")[1] || "",
                    ),
                },
                body: JSON.stringify({
                    branch_name: branchName,
                }),
            },
        );

        const result = await response.json();

        if (!response.ok) {
            alert(result.message || "Unable to link branch.");
            return;
        }

        const branchText = document.createElement("p");
        branchText.textContent = `Branch: ${result.branch}`;

        taskGithubBranch.replaceChildren(branchText);

        createGithubBranchButton.hidden = true;
        linkGithubBranchButton.hidden = true;
        linkGithubBranchContainer.hidden = true;
        unlinkGithubBranchButton.hidden = false;

        const taskResponse = await fetch(
            `/projects/${projectId}/tasks/${currentTaskId}`,
            {
                headers: {
                    Accept: "application/json",
                },
            },
        );

        const taskResult = await taskResponse.json();

        if (taskResponse.ok) {
            renderGithubCommits(taskResult.data.commits || []);
        }

        alert(result.message);
    } catch (error) {
        console.error("Error linking GitHub branch:", error);
        alert("Something went wrong while linking the branch.");
    }
});

// Close drawer
closeDrawerButton.addEventListener("click", closeTaskDrawer);
overlay.addEventListener("click", closeTaskDrawer);
