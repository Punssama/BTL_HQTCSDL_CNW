@extends('layouts.shop')

@section('title', 'Đơn hàng của tôi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Đơn hàng của tôi ({{ count($orders) }})</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Tài khoản: <strong class="font-mono text-slate-800">{{ $authSession['username'] }}</strong> · {{ $authSession['full_name'] }}
            </p>
        </div>
        <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">
            + Tiếp tục mua sắm
        </a>
    </div>

    <div class="space-y-4">
        @forelse ($orders as $order)
            @php
                $items = $details->get($order->order_id, collect());
                $orderPayments = $payments->get($order->order_id, collect());
                $orderShipments = $shipments->get($order->order_id, collect());
                $latestPay = $orderPayments->first();
                $latestShip = $orderShipments->first();
            @endphp
            <article class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-indigo-600">Đơn hàng #{{ $order->order_id }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-200 text-slate-700 tabular-nums">
                                {{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i') }}
                            </span>
                            <span class="font-bold text-emerald-700 tabular-nums">
                                {{ number_format($order->total_amount, 0, ',', '.') }} đ
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">
                            Địa chỉ giao: <strong class="text-slate-900">{{ $order->order_address }}</strong> ·
                            NV phụ trách:
                            @if ($order->staff_name)
                                <strong class="text-slate-900">{{ $order->staff_name }}</strong>
                            @else
                                <span class="text-amber-700 font-semibold">Chờ nhân viên trực ca tiếp nhận</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        @if ($latestPay)
                            <span class="px-2.5 py-1 rounded-full font-semibold {{ $latestPay->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                Thanh toán: {{ $latestPay->method }} ({{ $latestPay->status }})
                            </span>
                        @endif
                        @if ($latestShip)
                            <span class="px-2.5 py-1 rounded-full font-semibold {{ $latestShip->status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800' }}">
                                Giao hàng: {{ $latestShip->status }}
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full font-semibold bg-slate-100 text-slate-600">
                                Chờ tạo vận đơn
                            </span>
                        @endif
                    </div>
                </div>

                <div class="table-wrapper" tabindex="0">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-2.5">Sản phẩm</th>
                                <th class="px-4 py-2.5 text-right">SL</th>
                                <th class="px-4 py-2.5 text-right">Đơn giá</th>
                                <th class="px-5 py-2.5 text-right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($items as $item)
                                <tr>
                                    <td class="px-5 py-2.5 font-medium text-slate-900">{{ $item->product_name }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums">{{ $item->quantity }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums text-slate-600">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                                    <td class="px-5 py-2.5 text-right tabular-nums font-semibold text-slate-900">{{ number_format($item->line_total, 0, ',', '.') }} đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center space-y-3">
                <p class="text-sm text-slate-500">Bạn chưa có đơn hàng nào.</p>
                <a href="{{ route('shop.index') }}" class="inline-block px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">
                    Đi mua sắm ngay
                </a>
            </div>
        @endforelse
    </div>
@endsection
