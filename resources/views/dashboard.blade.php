@extends('layouts.app')

@section('title', 'Tổng quan')
@section('header', 'Tổng quan')

@section('content')
    <!-- KPI Cards -->
    <section aria-label="Chỉ số tổng quan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Doanh thu đã thu (Paid)</span>
                <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-xl font-bold text-slate-900 tabular-nums whitespace-nowrap">{{ number_format($stats['paid_revenue'], 0, ',', '.') }} đ</p>
            <p class="mt-1 text-xs text-slate-500 tabular-nums">Chờ thu: <strong class="text-amber-600">{{ number_format($stats['pending_revenue'], 0, ',', '.') }} đ</strong></p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Tổng giá trị tồn kho</span>
                <span class="p-2 rounded-lg bg-indigo-50 text-indigo-600">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-xl font-bold text-slate-900 tabular-nums whitespace-nowrap">{{ number_format($stats['inventory_value'], 0, ',', '.') }} đ</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['products_count'] }} sản phẩm đang kinh doanh</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Đơn hàng & Vận chuyển</span>
                <span class="p-2 rounded-lg bg-amber-50 text-amber-600">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-slate-900 tabular-nums">{{ $stats['orders_count'] }} đơn</p>
            <p class="mt-1 text-xs text-slate-500">Đang giao: <strong class="text-indigo-600">{{ $stats['shipping_count'] }}</strong> · Phiếu nhập: <strong>{{ $stats['purchases_count'] }}</strong></p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Đối tác & Nhân sự</span>
                <span class="p-2 rounded-lg bg-sky-50 text-sky-600">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-slate-900 tabular-nums">{{ $stats['customers_active'] }} KH · {{ $stats['staffs_active'] }} NV</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['suppliers_active'] }} nhà cung cấp · {{ $stats['migrations_count'] }} migrations</p>
        </div>
    </section>

    <!-- Main 2-column Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Recent Orders -->
        <section class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Đơn hàng gần đây</h2>
                @if (in_array('orders', $activeRole['modules'] ?? [], true))
                    <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Xem tất cả →</a>
                @endif
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Đơn hàng gần đây">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Mã đơn</th>
                            <th class="px-4 py-3">Khách hàng</th>
                            <th class="px-4 py-3">Nhân viên</th>
                            <th class="px-4 py-3">Ngày đặt</th>
                            <th class="px-4 py-3 text-right">Tổng tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-semibold text-indigo-600">#{{ $order->order_id }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $order->customer_name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $order->staff_name }}</td>
                                <td class="px-4 py-3 text-slate-500 tabular-nums">{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums whitespace-nowrap">{{ number_format($order->total_amount, 0, ',', '.') }} đ</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Chưa có đơn hàng nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Active Shipments -->
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Đơn đang giao hàng</h2>
                @if (in_array('ps', $activeRole['modules'] ?? [], true))
                    <a href="{{ route('ps.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Quản lý →</a>
                @endif
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($activeShipments as $ship)
                    <div class="p-4 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900">Vận đơn #{{ $ship->shipment_id }}</span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-medium">shipping</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1">Đơn #{{ $ship->order_id }} · Shipper: <strong>{{ $ship->staff_name ?? 'Chưa phân công' }}</strong></p>
                            <p class="text-xs text-slate-500 truncate mt-0.5">{{ $ship->order_address }}</p>
                        </div>
                        @if (($activeRole['can_write'] ?? true) && in_array('ps', $activeRole['modules'] ?? [], true))
                            <form action="{{ route('ps.shipments.complete-cod', $ship->shipment_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs font-medium px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 cursor-pointer whitespace-nowrap">
                                    Chốt COD
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-slate-400">Không có vận đơn nào đang giao.</div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Bottom Grid: Category Breakdown & Low Stock -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
            <h2 class="font-semibold text-slate-900 mb-4">Giá trị tồn kho theo danh mục</h2>
            @php $maxVal = max(1, collect($categoryBreakdown)->max('total_value')); @endphp
            <div class="space-y-3.5">
                @foreach ($categoryBreakdown as $cat)
                    @php $pct = round(($cat->total_value / $maxVal) * 100); @endphp
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="font-medium text-slate-800">{{ $cat->product_type }} <span class="text-xs text-slate-500">({{ $cat->product_count }} SP · {{ $cat->total_stock }} chiếc)</span></span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ number_format($cat->total_value, 0, ',', '.') }} đ</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-500" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Sản phẩm tồn kho thấp nhất</h2>
                @if (in_array('purchases', $activeRole['modules'] ?? [], true))
                    <a href="{{ route('purchases.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Nhập hàng →</a>
                @endif
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Sản phẩm tồn kho thấp">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5">Sản phẩm</th>
                            <th class="px-4 py-2.5">Danh mục</th>
                            <th class="px-4 py-2.5 text-right">Tồn kho</th>
                            <th class="px-4 py-2.5 text-right">Đơn giá</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($lowStockProducts as $p)
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-slate-900">{{ $p->product_name }}</td>
                                <td class="px-4 py-2.5 text-slate-500 text-xs">{{ $p->product_type }}</td>
                                <td class="px-4 py-2.5 text-right tabular-nums">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $p->stock <= 15 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $p->stock }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right tabular-nums text-slate-700 whitespace-nowrap">{{ number_format($p->price, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
