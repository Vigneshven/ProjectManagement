<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Website')</title>
    <link rel="stylesheet" href="{{ asset('css/project/project-list.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project-form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project-details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/task/task-drawer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project-add-task.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project-bulk-task.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project-edit-task.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project-delete-task.css') }}">
    <link rel="stylesheet" href="{{ asset('css/common/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/export-center.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js','resources/js/notification/notification.js'])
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
    <div>
        <h1>Project Manager</h1>

        @cannot('admin-access')
            <p>User Access</p>
        @else
            <p>Admin Access</p>
        @endcannot
    </div>

<nav id="navbar">
    @can('admin-access')
        <a href="/admin/dashboard">{{__('messages.dashboard')}}</a> |
    @endcan

    <a href="/">{{__('messages.home')}}</a> |
    <a href="/about">{{__('messages.about')}}</a> |
    <a href="/projects">{{__('messages.projects')}}</a>
    @can('admin-access')
    | <a href="{{ route('admin.export-center') }}">
            {{__('messages.export_center')}}
    </a>
    @endcan
    @guest
        <a href="{{ route('register') }}">
            <span class="auth-btn">{{__('messages.register')}}</span>
        </a>

        <a href="{{ route('login') }}">
            <span class="auth-btn">{{__('messages.login')}}</span>
        </a>
    @endguest

    @auth
        @can('admin-access')
            <div class="notification-dropdown" id="notificationDropdown"
            data-user-id="{{auth()->id()}}">
                <button type="button" class="notification-bell" id="notificationBell">
                    <x-heroicon-s-bell class="w-6 h-6 text-gray-800" />
                        <span class="notification-badge" id="notificationBadge"
                        style="{{$unreadNotificationsCount>0?'':'display:none'}}">
                            {{ $unreadNotificationsCount }}
                        </span>
                </button>

                <div class="notification-panel" id="notificationPanel">
                    <div class="notification-panel-header">
                        <h3>{{__('messages.notifications')}}</h3>
                        <span id="notificationUnreadCount">{{ $unreadNotificationsCount }} {{__('messages.unread')}}</span>
                    </div>
                    <div id="notificationList"
                    data-read-url="{{route('admin.notifications.read',['notification'=>'__notification_id__'])}}"
                    data-csrf-token="{{csrf_token()}}">
                        @forelse ($notifications as $notification)
                        <div class="notification-dropdown-item {{ $notification->read_at ? 'read' : 'unread' }}">
                            <strong>{{ $notification->data['title'] }}</strong>

                            <p>{{ $notification->data['message'] }}</p>

                            <small 
                            class="notification-time"
                            data-created-at="{{ $notification->created_at->toISOString() }}">{{ $notification->created_at->diffForHumans() }}</small>

                            @if (!$notification->read_at)
                                <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">{{__('messages.mark_as_read')}}</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="empty-text">{{__('messages.no_notifications')}}</p>
                    @endforelse
                    </div>
                </div>
            </div>
        @endcan

        <span>{{__('messages.welcome')}}, {{ auth()->user()->name }}</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">{{__('messages.logout')}}</button>
        </form>
    @endauth
       <form method="POST" action="{{ route('language.switch', ['locale' => 'en']) }}" id="languageForm">
    @csrf
     <label for="language">{{ __('messages.language') }}:</label>
    <select onchange="document.getElementById('languageForm').action =
        '{{ url('/language') }}/' + this.value;
        document.getElementById('languageForm').submit();">
        <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
        <option value="ta" {{ app()->getLocale() === 'ta' ? 'selected' : '' }}>தமிழ்</option>
    </select>
</form>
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