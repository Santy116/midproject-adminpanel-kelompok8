<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Minimarket</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <div class="flex min-h-screen">

        @include('components.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">

            @include('components.header')

            <main class="flex-1 bg-gray-100 p-6">
                <div class="mx-auto max-w-7xl">
                    @yield('content')
                </div>
            </main>

            @include('components.footer')

        </div>

    </div>

</body>
</html>