
@props(['title' => 'Home'])
@vite(['resources/css/app.css','resources/js/app.js'])
<script src="{{ asset('js/courses.js') }}" defer></script>
<script src="{{ asset('js/students.js') }}" defer></script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Training Institue</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen flex flex-col bg-gray-50">

    <x-navbar />

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />

</body>
</html>
