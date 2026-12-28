<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cửa hàng') — Mini Ecommerce</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6 min-w-0">
                <a href="{{ route('shop.index') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="font-bold text-slate-900 text-sm">Mini Ecommerce</div>
                        <div class="text-[11px] text-slate-500">Cửa hàng trực tuyến</div>
                    </div>
                </a>

                <nav class="hidden sm:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('shop.index') }}"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('shop.index') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        Sản phẩm
                    </a>
                    @if ($authSession)
                        <a href="{{ route('shop.orders') }}"
                           class="px-3 py-2 rounded-lg {{ request()->routeIs('shop.orders') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            Đơn hàng của tôi
                        </a>
                        @if (($authSession['role'] ?? '') !== 'customer')
                            <a href="{{ route('dashboard') }}"
                               class="px-3 py-2 rounded-lg text-emerald-700 bg-emerald-50 hover:bg-emerald-100">
                                ← Trang quản trị
                            </a>
                        @endif
                    @endif
                </nav>
            </div>

            <div class="flex items-center gap-2.5">
                @if ($authSession)
                    <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs">
                        <span class="font-mono font-semibold text-slate-900">{{ $authSession['username'] }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $activeRole['badge'] ?? 'bg-sky-100 text-sky-800 border-sky-200' }}">
                            {{ $authSession['role'] }}
                        </span>
                    </div>
                    <form action="{{ route('auth.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-100 cursor-pointer whitespace-nowrap">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="{{ route('auth.login') }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100">
                        Đăng nhập
                    </a>
                    <a href="{{ route('auth.register') }}" class="px-3.5 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">
                        Đăng ký
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
        Mini Ecommerce · Giao diện mua sắm dành cho Khách hàng · Phiên Session:
        <code class="text-slate-700">{{ $authSession ? $authSession['username'] . ' (' . $authSession['role'] . ')' : 'Khách vãng lai' }}</code>
    </footer>
</body>
</html>
