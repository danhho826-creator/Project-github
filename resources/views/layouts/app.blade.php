<!DOCTYPE html>
<html lang="vn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .error {
            color: red;
            font-size: 0.9em;
        }
        .alert-success {
            color: green;
            font-size: 1em;
        }''
    </style>
</head>
<body>
    <h1>@yield('title')</h1>
    <div>
        @if(session('success'))
            <div class="alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        @yield('content')
    </div>
    <a href="/tasks">Quay lại danh sách</a>

</body>
</html>