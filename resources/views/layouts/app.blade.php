<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Exam System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: #f5f5f5; font-family: system-ui, -apple-system, sans-serif; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        nav { background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px; }
        nav ul { list-style: none; padding: 0; margin: 0; display: flex; }
        nav li { margin: 0; }
        nav a { display: block; padding: 20px 25px; color: #333; text-decoration: none; }
        nav a:hover { background: #f0f0f0; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="{{ route('exams.index') }}">Exams</a></li>
            <li><a href="{{ route('bookings.index') }}">Bookings</a></li>
            <li><a href="{{ route('results.index') }}">Results</a></li>
        </ul>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>