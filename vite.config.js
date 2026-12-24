import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js','resources/js/project-datatables.js',
                'resources/js/task-datatables.js','resources/js/task-drawer.js',
                'resources/js/task-model.js','resources/js/bulk-task.js',
                'resources/js/edit-task.js','resources/js/delete-task.js',
                'resources/js/auth.js','resources/js/stream/report-queue.js',
                'resources/js/notification/notification.js',
                'resources/js/user/userDashboard.js'
            ],
            refresh: true,
        }),
    ],
});
