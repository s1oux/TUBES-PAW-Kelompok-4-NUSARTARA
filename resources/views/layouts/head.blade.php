<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ config('app.name', 'NUSARTARA') }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo-nusartara.png') }}">
<link rel="stylesheet" href="{{ asset('css/cbs/variables.css') }}">
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>
[x-cloak]{display:none!important}
:root{--cbs-cream:#F8F5EF;--cbs-paper:#FFFDFA;--cbs-terracotta:#A64B2A;--cbs-terracotta-dark:#873B21;--cbs-caramel:#D99A55;--cbs-sage:#66765B;--cbs-ink:#292B27;--cbs-muted:#77766E;--cbs-line:#E9E2D8}
html{scroll-behavior:smooth}body{background:var(--cbs-cream);color:var(--cbs-ink)}
.bg-gray-100{background-color:var(--cbs-cream)!important}.bg-white{background-color:var(--cbs-paper)!important}.bg-gray-800{background-color:var(--cbs-terracotta)!important}
.hover\:bg-gray-700:hover{background-color:var(--cbs-terracotta-dark)!important}
.text-gray-900,.text-gray-800{color:var(--cbs-ink)!important}.text-gray-700,.text-gray-600{color:#514F48!important}.text-gray-500,.text-gray-400{color:var(--cbs-muted)!important}
.text-indigo-600,.text-indigo-700{color:var(--cbs-terracotta)!important}.bg-indigo-500,.bg-indigo-600{background-color:var(--cbs-terracotta)!important}
.bg-emerald-500{background-color:var(--cbs-sage)!important}.text-emerald-500,.text-emerald-600{color:var(--cbs-sage)!important}
.border-gray-100,.border-gray-200,.border-gray-300{border-color:var(--cbs-line)!important}
input:not([type=checkbox]):not([type=radio]):not([type=file]):not([type=hidden]),select,textarea{border-color:#DDD4C8!important;background-color:#FFFEFC!important;border-radius:.7rem!important}
textarea{resize:none!important}
input:not([type=checkbox]):not([type=radio]):not([type=file]):focus,select:focus,textarea:focus{border-color:var(--cbs-terracotta)!important;--tw-ring-color:rgba(166,75,42,.18)!important;box-shadow:0 0 0 3px rgba(166,75,42,.12)!important}
button,a{-webkit-tap-highlight-color:transparent}.cbs-card,.rounded-lg.bg-white:not(a):not(button),.rounded-xl.bg-white:not(a):not(button),.rounded-2xl.bg-white:not(a):not(button){background:var(--cbs-paper)!important;border:1px solid var(--cbs-line);border-radius:1rem;box-shadow:0 2px 6px rgba(43,29,20,.06),0 8px 20px rgba(43,29,20,.05)!important}
.cbs-sidebar{overflow-y:auto;background:#292B27;color:#F8F5EF;width:264px;min-height:100vh;position:fixed;inset:0 auto 0 0;z-index:40;display:flex;flex-direction:column;padding:1.35rem 1rem}
.cbs-sidebar-link{display:flex;align-items:center;gap:.8rem;padding:.72rem .85rem;border-radius:.75rem;color:#D8D5CC;font-size:.9rem;font-weight:500;transition:.18s ease}
.cbs-sidebar-link:hover{background:rgba(255,255,255,.08);color:white}.cbs-sidebar-link.active{background:var(--cbs-terracotta);color:white}
.cbs-content{margin-left:264px;min-height:100vh}.cbs-topbar{background:rgba(255,253,250,.92);border-bottom:1px solid var(--cbs-line);backdrop-filter:blur(12px)}
.cbs-mobile-nav{display:none}.cbs-page-heading{background:rgba(255,253,250,.7);border-bottom:1px solid var(--cbs-line)}
.cbs-btn-primary{background:var(--cbs-terracotta)!important;color:white!important;border-color:var(--cbs-terracotta)!important;border-radius:.7rem!important}.cbs-btn-primary:hover{background:var(--cbs-terracotta-dark)!important}
table thead{background:#F4EFE7}table th{color:#69665D;font-weight:600;letter-spacing:.035em;padding:.75rem 1rem}table td{padding:.7rem 1rem}table tbody tr:hover{background:#FBF8F2}.bg-gray-50{background-color:#F8F3EA!important}
@media(max-width:767px){.cbs-sidebar{position:relative;width:100%;min-height:auto;padding:.8rem 1rem}.cbs-content{margin-left:0}.cbs-page-heading{padding-top:1rem;padding-bottom:1rem}}
</style>
