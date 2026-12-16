<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Website')</title>
    <link rel="stylesheet" href="{{ asset('css/project-list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project-form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project-details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/task-drawer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project-add-task.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project-bulk-task.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project-edit-task.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project-delete-task.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            line-height: 1.6;
        }

        #header {
            background: #B4E0DE;
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 10px;
        }

        h1 {
            color: #140F0F;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        #navbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #navbar a {
            text-decoration: none;
            font-size: 20px;
            font-weight: 500;
            color: #140F0F;
            padding: 10px;
            border-radius: 6px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        #navbar a:hover {
            background-color: rgba(106, 6, 6, 0.08);
            color: #000000;
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            text-align: left;
        }

        footer {
            background-color: #140F0F;
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.25rem 5%;
            font-size: 0.9rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div id="header">
        <h1>
            Project Manager
        </h1>
        <nav id="navbar">
            <a href="/">Home</a> | <a href="/about">About</a> | <a href="/projects">Projects</a>
        </nav>
    </div>
    <main>
        @yield('content')
    </main>

    <footer>
        <p>@ 2026 Project Management</p>
    </footer>
    @stack('scripts')
</body>

</html>