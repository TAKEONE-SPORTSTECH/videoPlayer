<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Taekwondo Match Card')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@if(session('success'))
  <div class="flash-success">{{ session('success') }}</div>
@endif

@yield('content')

@stack('modals')
<script src="{{ asset('js/video.js') }}"></script>
@stack('scripts')
</body>
</html>
