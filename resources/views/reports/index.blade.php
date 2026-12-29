@extends('layouts.app')

@section('title', 'Báo cáo tổng hợp')
@section('header', 'Báo cáo tổng hợp')

@section('content')
    <!-- Executive KPI Row -->
    <section aria-label="Chỉ số điều hành" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Tổng giá trị đơn hàng</span>
            <p class="mt-2 text-xl font-bold text-slate-900 tabular-nums whitespace-nowrap">{{ number_format($kpis['orders_value'], 0, ',', '.') }} đ</p>
            <p class="mt-1 text-xs text-slate-500">{{ $kpis['orders_count'] }} đơn hàng</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Thực thu (Đã thanh toán)</span>
            <p class="mt-2 text-xl font-bold text-emerald-700 tabular-nums whitespace-nowrap">{{ number_format($kpis['paid_revenue'], 0, ',', '.') }} đ</p>
            <p class="mt-1 text-xs text-slate-500 tabular-nums">Chờ thu: <strong class="text-amber-600">{{ number_format($kpis['pending_revenue'], 0, ',', '.') }} đ</strong></p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Tổng chi phí nhập hàng</span>
            <p class="mt-2 text-xl font-bold text-slate-900 tabular-nums whitespace-nowrap">{{ number_format($kpis['purchase_cost'], 0, ',', '.') }} đ</p>
            <p class="mt-1 text-xs text-slate-500">Theo phiếu nhập kho</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <span class="text-xs font-medium uppercase tracking-wider text-slate-500">Giá trị tồn kho hiện tại</span>
            <p class="mt-2 text-xl font-bold text-indigo-600 tabular-nums whitespace-nowrap">{{ number_format($kpis['inventory_value'], 0, ',', '.') }} đ</p>
            <p class="mt-1 text-xs text-slate-500">Giao xong: {{ $kpis['delivered_count'] }} · Đang giao: {{ $kpis['shipping_count'] }}</p>
        </div>
    </section>

    <!-- Row 1: Payment Breakdown & Inventory by Category -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Doanh thu theo phương thức thanh toán</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Doanh thu theo phương thức">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Phương thức</th>
                            <th class="px-4 py-3 text-right">Số GD</th>
                            <th class="px-4 py-3 text-right">Đã thu</th>
                            <th class="px-4 py-3 text-right">Chờ thu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($paymentByMethod as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $row->method }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-600">{{ $row->txn_count }}</td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold text-emerald-700 whitespace-nowrap">{{ number_format($row->paid_amount, 0, ',', '.') }} đ</td>
                                <td class="px-4 py-3 text-right tabular-nums text-amber-700 whitespace-nowrap">{{ number_format($row->pending_amount, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Tồn kho theo danh mục sản phẩm</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Tồn kho theo danh mục">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Danh mục</th>
                            <th class="px-4 py-3 text-right">Số SP</th>
                            <th class="px-4 py-3 text-right">Tồn kho</th>
                            <th class="px-4 py-3 text-right">Giá trị tồn</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($inventoryByCategory as $cat)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $cat->product_type }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-600">{{ $cat->product_count }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-700">{{ $cat->total_stock }}</td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold text-slate-900 whitespace-nowrap">{{ number_format($cat->total_value, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Row 2: Sales Performance & Delivery Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Doanh số theo nhân viên bán hàng</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Doanh số nhân viên">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Nhân viên</th>
                            <th class="px-4 py-3 text-right">Số đơn</th>
                            <th class="px-4 py-3 text-right">Tổng doanh số</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($salesByStaff as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $row->staff_name }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-600">{{ $row->order_count }}</td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold text-indigo-700 whitespace-nowrap">{{ number_format($row->total_sales, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Hiệu suất giao vận theo Shipper</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Hiệu suất giao vận">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Nhân viên giao hàng</th>
                            <th class="px-4 py-3 text-right">Tổng vận đơn</th>
                            <th class="px-4 py-3 text-right">Đã giao</th>
                            <th class="px-4 py-3 text-right">Đang giao</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($deliveryByStaff as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $row->staff_name }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-700">{{ $row->total_shipments }}</td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold text-emerald-700">{{ $row->delivered_count }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-amber-700">{{ $row->shipping_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Row 3: Purchases by Supplier & HR Structure -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Chi phí nhập hàng theo nhà cung cấp</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Chi phí nhập hàng">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Nhà cung cấp</th>
                            <th class="px-4 py-3 text-right">Phiếu</th>
                            <th class="px-4 py-3 text-right">SL nhập</th>
                            <th class="px-4 py-3 text-right">Tổng chi phí</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($purchasesBySupplier as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $row->supplier_name }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-600">{{ $row->receipt_count }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-600">{{ $row->total_qty }}</td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold text-slate-900 whitespace-nowrap">{{ number_format($row->total_cost, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Cơ cấu nhân sự theo phòng ban</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Cơ cấu nhân sự">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Phòng ban</th>
                            <th class="px-4 py-3 text-right">Tổng NV</th>
                            <th class="px-4 py-3 text-right">Đang làm việc</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($hrByDepartment as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $row->department_name }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-600">{{ $row->total_staff }}</td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold text-emerald-700">{{ $row->active_staff }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
