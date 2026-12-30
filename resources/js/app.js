import "./bootstrap";
import "datatables.net-dt/css/dataTables.dataTables.css";
import dayjs from "dayjs";
import relativeTime from "dayjs/plugin/relativeTime";

dayjs.extend(relativeTime);

window.Echo.channel("test-channel").listen("TestBroadcastEvent", (event) => {
    console.log("Broadcast received: ", event);
});

const notificationDropDown = document.getElementById("notificationDropdown");

function updateNotificationTimes() {
    document.querySelectorAll(".notification-time").forEach((element) => {
        const createdAt = element.dataset.createdAt.replace(
            /\.(\d{3})\d+Z$/,
            ".$1Z",
        );
        element.textContent = dayjs(createdAt).fromNow();
    });
}

setInterval(() => {
    updateNotificationTimes();
}, 10000);

document.getElementById("notificationBell")?.addEventListener("click", () => {
    updateNotificationTimes();
});

if (notificationDropDown) {
    const adminId = notificationDropDown.dataset.userId;

    window.Echo.private(`admin.${adminId}`).listen(
        "AdminNotificationEvent",
        (event) => {
            const notificationBadge =
                document.getElementById("notificationBadge");
            const unreadCountElement = document.getElementById(
                "notificationUnreadCount",
            );
            const notificationList =
                document.getElementById("notificationList");

            const currentCount =
                Number(notificationBadge.textContent.trim()) || 0;
            const newCount = currentCount + 1;

            notificationBadge.textContent = newCount;
            notificationBadge.style.display = "inline-block";

            unreadCountElement.textContent = `${newCount} unread`;

            const emptyMessage = notificationList.querySelector(".empty-text");

            if (emptyMessage) {
                emptyMessage.remove();
            }

            const notificationItem = document.createElement("div");
            notificationItem.classList.add(
                "notification-dropdown-item",
                "unread",
            );

            const title = document.createElement("strong");
            title.textContent = event.title;

            const message = document.createElement("p");
            message.textContent = event.message;

            const timestamp = document.createElement("small");
            // timestamp.textContent=new Date(event.created_at).toLocaleString();
            timestamp.classList.add("notification-time");
            timestamp.dataset.createdAt = event.created_at;
            timestamp.textContent = "Just Now";

            const form = document.createElement("form");

            form.action = notificationList.dataset.readUrl.replace(
                "__notification_id__",
                event.notification_id,
            );

            form.method = "POST";

            const csrfToken = document.createElement("input");
            csrfToken.type = "hidden";
            csrfToken.name = "_token";
            csrfToken.value = notificationList.dataset.csrfToken;

            const method = document.createElement("input");
            method.type = "hidden";
            method.name = "_method";
            method.value = "PATCH";

            const readButton = document.createElement("button");
            readButton.type = "submit";
            readButton.textContent = "Mark as read";

            form.append(csrfToken, method, readButton);

            notificationItem.append(title, message, timestamp, form);

            notificationList.prepend(notificationItem);
        },
    );
}

// presence channel

const projectId = document.getElementById("projectId")?.value;
const onlineUsersContainer = document.getElementById("onlineUsers");

if (projectId && onlineUsersContainer) {
    let onlineUsers = [];

    function renderOnlineUsers() {
        onlineUsersContainer.innerHTML = "";

        onlineUsers.forEach((user) => {
            const userElement = document.createElement("div");
            userElement.textContent = `${user.name} - Online`;
            onlineUsersContainer.appendChild(userElement);
        });
    }
    window.Echo.join(`projects.${projectId}`)
        .here((users) => {
            onlineUsers = users;
            renderOnlineUsers();
        })
        .joining((user) => {
            onlineUsers.push(user);
            renderOnlineUsers();
        })
        .leaving((user) => {
            onlineUsers = onlineUsers.filter(
                (onlineUsers) => onlineUsers.id !== user.id,
            );
            renderOnlineUsers();
        });
}
