@extends('layouts.shop')

@section('title', 'Mua sắm trực tuyến')

@section('content')
    <!-- Hero & Search -->
    <section class="rounded-2xl bg-slate-900 text-white p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-xl">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-indigo-500/20 text-indigo-200 border border-indigo-400/30">
                Giao diện Khách hàng · Đặt hàng trực tuyến
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold mt-2">Chọn sản phẩm công nghệ chính hãng</h1>
            <p class="text-sm text-slate-300 mt-1.5">
                Thêm sản phẩm vào giỏ hàng, chọn thanh toán COD / Chuyển khoản / Thẻ và theo dõi trạng thái giao hàng theo thời gian thực.
            </p>
        </div>

        <form method="GET" action="{{ route('shop.index') }}" class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
            <input type="text" name="q" value="{{ $search }}" placeholder="Tìm tên sản phẩm..."
                class="min-h-[42px] sm:w-56 rounded-xl bg-slate-800 border border-slate-700 px-3.5 text-sm text-white placeholder-slate-400 focus:border-indigo-400 outline-none">
            <select name="type_id" class="min-h-[42px] rounded-xl bg-slate-800 border border-slate-700 px-3 text-sm text-white">
                <option value="">Tất cả danh mục</option>
                @foreach ($productTypes as $pt)
                    <option value="{{ $pt->product_type_id }}" @selected((string) $typeId === (string) $pt->product_type_id)>
                        {{ $pt->product_type }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[42px] px-4 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500 cursor-pointer">
                Tìm kiếm
            </button>
        </form>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Product Grid -->
        <section class="lg:col-span-8 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Sản phẩm đang mở bán ({{ count($products) }})</h2>
                @if ($search !== '' || ($typeId !== null && $typeId !== ''))
                    <a href="{{ route('shop.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">Xóa bộ lọc</a>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse ($products as $p)
                    <article class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-col justify-between gap-4 hover:border-indigo-300 transition-colors">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                                    {{ $p->product_type }}
                                </span>
                                @if ($p->stock > 0)
                                    <span class="text-[11px] font-medium text-emerald-700">Còn {{ $p->stock }} sp</span>
                                @else
                                    <span class="text-[11px] font-semibold text-rose-600">Hết hàng</span>
                                @endif
                            </div>
                            <h3 class="font-bold text-slate-900 mt-2 text-base">{{ $p->product_name }}</h3>
                            <div class="text-lg font-bold text-indigo-600 mt-1 tabular-nums">
                                {{ number_format($p->price, 0, ',', '.') }} đ
                            </div>
                        </div>

                        @if ($authSession)
                            <form action="{{ route('shop.cart.add') }}" method="POST" class="flex items-center gap-2 pt-2 border-t border-slate-100">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $p->product_id }}">
                                <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $p->stock) }}"
                                    @disabled($p->stock <= 0)
                                    class="w-20 min-h-[38px] rounded-lg border border-slate-300 px-2.5 text-sm text-center tabular-nums">
                                <button type="submit" @disabled($p->stock <= 0)
                                    class="flex-1 min-h-[38px] rounded-lg text-xs font-semibold transition-colors {{ $p->stock > 0 ? 'bg-indigo-600 text-white hover:bg-indigo-700 cursor-pointer' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                                    {{ $p->stock > 0 ? '+ Thêm vào giỏ' : 'Tạm hết hàng' }}
                                </button>
                            </form>
                        @else
                            <div class="pt-2 border-t border-slate-100">
                                <a href="{{ route('auth.login') }}"
                                   class="block w-full text-center py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800">
                                    Đăng nhập để đặt mua
                                </a>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="sm:col-span-2 bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                        Không tìm thấy sản phẩm phù hợp.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Shopping Cart & Checkout Panel -->
        <aside class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden lg:sticky lg:top-20">
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Giỏ hàng của bạn</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 tabular-nums">
                    {{ $cartCount }} sản phẩm
                </span>
            </div>

            @if (!$authSession)
                <div class="p-5 text-center space-y-3">
                    <p class="text-sm text-slate-600">Hãy đăng nhập hoặc tạo tài khoản khách hàng để thêm sản phẩm vào giỏ và thanh toán.</p>
                    <div class="flex gap-2 justify-center">
                        <a href="{{ route('auth.login') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">Đăng nhập</a>
                        <a href="{{ route('auth.register') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">Tạo tài khoản</a>
                    </div>
                </div>
            @elseif (empty($cartItems))
                <div class="p-6 text-center text-sm text-slate-500">
                    Giỏ hàng đang trống. Chọn sản phẩm bên trái để thêm vào giỏ.
                </div>
            @else
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                    @foreach ($cartItems as $item)
                        <div class="p-4 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-medium text-sm text-slate-900 truncate">{{ $item['product_name'] }}</div>
                                <div class="text-xs text-slate-500 tabular-nums">{{ number_format($item['price'], 0, ',', '.') }} đ × {{ $item['quantity'] }}</div>
                                <div class="text-xs font-bold text-indigo-600 tabular-nums mt-0.5">{{ number_format($item['line_total'], 0, ',', '.') }} đ</div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <form action="{{ route('shop.cart.update') }}" method="POST" class="flex items-center gap-1">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}"
                                        class="w-14 h-8 rounded border border-slate-300 px-1.5 text-xs text-center tabular-nums">
                                    <button type="submit" class="h-8 px-2 rounded bg-slate-100 text-[11px] font-medium text-slate-700 hover:bg-slate-200 cursor-pointer">Lưu</button>
                                </form>
                                <form action="{{ route('shop.cart.remove', $item['product_id']) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Xóa" class="h-8 px-2 rounded bg-rose-50 text-xs text-rose-600 hover:bg-rose-100 cursor-pointer">✕</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-5 border-t border-slate-200 bg-slate-50/70 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-700">Tổng thanh toán</span>
                        <span class="text-lg font-bold text-emerald-700 tabular-nums">{{ number_format($cartTotal, 0, ',', '.') }} đ</span>
                    </div>

                    <form action="{{ route('shop.checkout') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label for="shop-address" class="block text-xs font-medium text-slate-700 mb-1">Địa chỉ giao hàng *</label>
                            <input id="shop-address" type="text" name="order_address" required
                                value="{{ old('order_address', $customerProfile->customer_address ?? '') }}"
                                placeholder="Số nhà, đường, quận/huyện, thành phố"
                                class="w-full min-h-[40px] rounded-lg border border-slate-300 bg-white px-3 text-xs">
                        </div>

                        <div>
                            <label for="shop-method" class="block text-xs font-medium text-slate-700 mb-1">Phương thức thanh toán *</label>
                            <select id="shop-method" name="method" class="w-full min-h-[40px] rounded-lg border border-slate-300 bg-white px-3 text-xs">
                                <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                                <option value="online_banking">Chuyển khoản Online Banking</option>
                                <option value="credit_card">Thẻ tín dụng (Credit Card)</option>
                            </select>
                        </div>

                        <div>
                            <label for="shop-card" class="block text-xs font-medium text-slate-700 mb-1">4 số cuối thẻ (nếu chọn Thẻ tín dụng)</label>
                            <input id="shop-card" type="text" name="credit_card_last4" maxlength="4" pattern="\d{4}" placeholder="VD: 4242"
                                class="w-full min-h-[38px] rounded-lg border border-slate-300 bg-white px-3 text-xs font-mono">
                        </div>

                        <button type="submit"
                            class="w-full min-h-[44px] rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition-colors cursor-pointer">
                            Đặt hàng ngay
                        </button>
                    </form>
                </div>
            @endif
        </aside>
    </div>
@endsection
