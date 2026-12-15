<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">
    <div class="min-h-screen flex flex-col items-center pt-6 sm:justify-center sm:pt-0">
        <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">{{ config('app.name') }}</a>
        <div class="mt-6 w-full overflow-hidden bg-white px-6 py-6 shadow-md sm:max-w-md sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
