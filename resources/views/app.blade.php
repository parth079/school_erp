<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - School ERP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #3b82f6;
            --secondary: #6366f1;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #06b6d4;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #333;
        }
        .container-fluid {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px;
            overflow-y: auto;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: bold;
        }
        .sidebar a, .sidebar button {
            display: block;
            padding: 12px 15px;
            margin-bottom: 5px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            width: 100%;
        }
        .sidebar a:hover, .sidebar button:hover {
            background-color: rgba(255, 255, 255, 0.2);
            padding-left: 20px;
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar-left h1 {
            font-size: 20px;
            color: #333;
        }
        .topbar-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .user-menu {
            position: relative;
        }
        .user-menu button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 18px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        .btn-primary:hover {
            background: #2563eb;
        }
        .btn-success {
            background: var(--success);
            color: white;
        }
        .btn-danger {
            background: var(--danger);
            color: white;
        }
        .btn-info {
            background: var(--info);
            color: white;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table thead {
            background: #f3f4f6;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .table tr:hover {
            background: #f9fafb;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid var(--success);
        }
        .alert-error {
            background: #fee2e2;
            color: #7f1d1d;
            border-left: 4px solid var(--danger);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            text-align: center;
            border-top: 4px solid var(--primary);
        }
        .stat-card h4 {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }
        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary);
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
            .content {
                padding: 15px;
            }
            .grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>School ERP</h2>
            
            @if(auth()->user())
                <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    <strong>{{ auth()->user()->name }}</strong>
                    <p style="font-size: 12px; opacity: 0.8; margin-top: 5px;">
                        {{ auth()->user()->role?->name ?? 'User' }}
                    </p>
                </div>
            @endif

            <a href="{{ route('dashboard') }}">📊 Dashboard</a>

            @if(auth()->user()?->hasRole('super-admin') || auth()->user()?->hasRole('admin'))
                <h4 style="margin-top: 25px; margin-bottom: 10px; font-size: 12px; opacity: 0.9; text-transform: uppercase;">Academic</h4>
                <a href="{{ route('students.index') }}">👥 Students</a>
                <a href="{{ route('classes.index') }}">📚 Classes</a>
                <a href="{{ route('sections.index') }}">📋 Sections</a>
                <a href="{{ route('subjects.index') }}">📖 Subjects</a>

                <h4 style="margin-top: 25px; margin-bottom: 10px; font-size: 12px; opacity: 0.9; text-transform: uppercase;">Operations</h4>
                <a href="{{ route('attendance.index') }}">✅ Attendance</a>
                <a href="{{ route('fees.index') }}">💰 Fees</a>
                <a href="{{ route('fees.structures') }}">💳 Fee Structure</a>
                <a href="{{ route('exams.index') }}">📝 Exams</a>
                <a href="{{ route('results.index') }}">📊 Results</a>

                <h4 style="margin-top: 25px; margin-bottom: 10px; font-size: 12px; opacity: 0.9; text-transform: uppercase;">Learning</h4>
                <a href="{{ route('homework.index') }}">📚 Homework</a>
                <a href="{{ route('study-materials.index') }}">📄 Study Materials</a>

                <h4 style="margin-top: 25px; margin-bottom: 10px; font-size: 12px; opacity: 0.9; text-transform: uppercase;">Reports</h4>
                <a href="{{ route('attendance.report') }}">📊 Attendance Report</a>
                <a href="{{ route('fees.report') }}">💹 Fee Report</a>
            @elseif(auth()->user()?->hasRole('teacher'))
                <h4 style="margin-top: 25px; margin-bottom: 10px; font-size: 12px; opacity: 0.9; text-transform: uppercase;">Teaching</h4>
                <a href="{{ route('attendance.index') }}">✅ Mark Attendance</a>
                <a href="{{ route('homework.index') }}">📚 Homework</a>
                <a href="{{ route('homework.create') }}">➕ Assign Homework</a>
                <a href="{{ route('study-materials.index') }}">📄 Study Materials</a>
                <a href="{{ route('exams.enter-marks') }}">📝 Enter Marks</a>
            @elseif(auth()->user()?->hasRole('student'))
                <h4 style="margin-top: 25px; margin-bottom: 10px; font-size: 12px; opacity: 0.9; text-transform: uppercase;">My Learning</h4>
                <a href="{{ route('attendance.my-report') }}">✅ My Attendance</a>
                <a href="{{ route('homework.index') }}">📚 Homework</a>
                <a href="{{ route('study-materials.index') }}">📄 Study Materials</a>
                <a href="{{ route('results.my-results') }}">📊 My Results</a>
                <a href="{{ route('fees.my-fees') }}">💰 My Fees</a>
            @endif

            <h4 style="margin-top: 25px; margin-bottom: 10px; font-size: 12px; opacity: 0.9; text-transform: uppercase;">Account</h4>
            <a href="{{ route('notifications.index') }}">🔔 Notifications</a>
            <a href="{{ route('profile.edit') }}">👤 Profile</a>
            
            <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px;">
                @csrf
                <button type="submit" style="width: 100%; padding: 12px 15px; background-color: rgba(255, 255, 255, 0.2); color: white; border: none; border-radius: 5px; cursor: pointer; text-align: left;">
                    🚪 Logout
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <div class="topbar">
                <div class="topbar-left">
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="topbar-right">
                    <a href="{{ route('notifications.index') }}" style="text-decoration: none; color: var(--primary); font-size: 20px;">🔔</a>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                @if($errors->any())
                    <div class="alert alert-error">
                        <strong>Error!</strong>
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
