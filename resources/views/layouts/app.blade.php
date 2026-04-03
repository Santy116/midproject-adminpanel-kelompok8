<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Midpanel Kelompok 8</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">
    <div class="flex min-h-screen">
        @include('components.sidebar')

        <div class="flex flex-1 flex-col">
            @include('components.header')

            <main class="flex-1 p-6">
                @yield('content')
            </main>

            @include('components.footer')
        </div>
    </div>
</body>
</html>