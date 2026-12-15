<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="min-h-screen bg-gray-100 font-sans antialiased text-gray-900">
    @include('layouts.navigation')

    @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">{{ $header }}</div>
        </header>
    @endisset

    <main>{{ $slot }}</main>
</body>
</html>
