const notificationBell = document.getElementById('notificationBell');
const notificationPanel = document.getElementById('notificationPanel');

if (notificationBell && notificationPanel) {
    notificationBell.addEventListener('click', () => {
        notificationPanel.style.display =
            notificationPanel.style.display === 'block' ? 'none' : 'block';
    });

    document.addEventListener('click', (event) => {
        if (!notificationBell.contains(event.target) &&
            !notificationPanel.contains(event.target)) {
            notificationPanel.style.display = 'none';
        }
    });
}