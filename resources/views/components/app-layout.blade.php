<!DOCTYPE html>
<html lang="id">
<head>@include('layouts.head')</head>
@php $isBackoffice=auth()->check()&&(auth()->user()->isPemilik()||auth()->user()->isTimCatering()); @endphp
<body class="min-h-screen bg-gray-100 font-sans antialiased text-gray-900">
    @include('layouts.navigation')
    <div class="{{ $isBackoffice ? 'cbs-content' : 'min-h-screen' }}">
        @isset($header)<header class="cbs-page-heading"><div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">{{ $header }}</div></header>@endisset
        <main>{{ $slot }}</main>
        <footer class="px-6 py-6 text-center text-xs text-gray-400">© {{ date('Y') }} Catering Bu Sar · Sistem Informasi Pengelolaan Catering</footer>
    </div>
</body></html>
