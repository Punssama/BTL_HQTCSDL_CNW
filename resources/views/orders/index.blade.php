@extends('layouts.app')

@section('title', 'Đơn hàng')
@section('header', 'Đơn hàng')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-semibold text-slate-900">Danh sách đơn hàng ({{ count($orders) }})</h2>
        <div class="flex items-center gap-2">
            <a href="{{ route('orders.pos') }}"
                class="px-4 min-h-[42px] inline-flex items-center rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 whitespace-nowrap">
                + Quầy bán hàng (POS)
            </a>
            <button type="button" data-open-dialog="dlg-add-order"
                class="px-4 min-h-[42px] rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer whitespace-nowrap">
                + Tạo nhanh 1 SP
            </button>
        </div>
    </div>

    @if (($unassignedCount ?? 0) > 0)
        <div class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 flex items-center justify-between gap-3">
            <div>
                <strong>Có {{ $unassignedCount }} đơn hàng khách tự đặt trên web đang để trống mã nhân viên</strong> — nhân viên trực ca vui lòng chọn mã nhân viên và bấm <strong>Nhận đơn</strong> ở danh sách bên dưới.
            </div>
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($orders as $order)
            @php
                $items = $details->get($order->order_id, collect());
                $isUnassigned = $order->staff_id === null;
            @endphp
            <article class="bg-white rounded-xl border {{ $isUnassigned ? 'border-amber-400 ring-1 ring-amber-200' : 'border-slate-200' }} shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex flex-col gap-3 {{ $isUnassigned ? 'bg-amber-50/60' : 'bg-slate-50/60' }}">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-base font-bold text-indigo-600">Đơn hàng #{{ $order->order_id }}</span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-200 text-slate-700 tabular-nums">
                                    {{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i') }}
                                </span>
                                <span class="text-sm font-bold text-emerald-700 tabular-nums">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                                @if ($isUnassigned)
                                    <span class="text-xs px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300 font-semibold">
                                        Chờ NV trực ca điền mã
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 mt-1">
                                Khách hàng: <strong class="text-slate-900">{{ $order->customer_name }}</strong> ·
                                NV xử lý:
                                @if ($isUnassigned)
                                    <strong class="text-amber-700">Chưa có (Trống)</strong>
                                @else
                                    <strong class="text-slate-900">#{{ $order->staff_id }} {{ $order->staff_name }}</strong>
                                @endif
                                · Địa chỉ: {{ $order->order_address }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-1.5 shrink-0">
                            <button type="button" data-open-dialog="dlg-add-detail-{{ $order->order_id }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100 cursor-pointer">+ Thêm SP</button>
                            <button type="button" data-open-dialog="dlg-edit-order-{{ $order->order_id }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Sửa địa chỉ</button>
                            <form action="{{ route('orders.destroy', $order->order_id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa đơn</button>
                            </form>
                        </div>
                    </div>

                    @if ($isUnassigned)
                        <form action="{{ route('orders.assign-staff', $order->order_id) }}" method="POST"
                            class="pt-2.5 border-t border-amber-200/80 flex flex-wrap items-center gap-2">
                            @csrf @method('PATCH')
                            <label for="assign-staff-{{ $order->order_id }}" class="text-xs font-semibold text-amber-900">
                                Nhân viên trực ca tiếp nhận đơn:
                            </label>
                            <select id="assign-staff-{{ $order->order_id }}" name="staff_id" required
                                class="min-h-[36px] rounded-lg border border-amber-300 bg-white px-2.5 text-xs text-slate-800">
                                <option value="">-- Chọn mã nhân viên trực ca --</option>
                                @foreach ($staffs as $s)
                                    <option value="{{ $s->staff_id }}">#{{ $s->staff_id }} — {{ $s->staff_name }}</option>
                                @endforeach
                            </select>
                            <button type="submit"
                                class="min-h-[36px] px-3.5 rounded-lg bg-amber-600 text-white text-xs font-semibold hover:bg-amber-700 cursor-pointer">
                                Nhận đơn &amp; Điền mã NV
                            </button>
                        </form>
                    @endif
                </div>

                <div class="table-wrapper" tabindex="0" role="region" aria-label="Chi tiết đơn hàng #{{ $order->order_id }}">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-2.5">Sản phẩm</th>
                                <th class="px-4 py-2.5 text-right">Số lượng</th>
                                <th class="px-4 py-2.5 text-right">Đơn giá</th>
                                <th class="px-4 py-2.5 text-right">Thành tiền</th>
                                <th class="px-5 py-2.5 text-right">Xóa dòng</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($items as $item)
                                <tr>
                                    <td class="px-5 py-2.5 font-medium text-slate-900">#{{ $item->product_id }} {{ $item->product_name }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums">{{ $item->quantity }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums text-slate-600">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums font-semibold text-slate-900">{{ number_format($item->line_total, 0, ',', '.') }} đ</td>
                                    <td class="px-5 py-2.5 text-right">
                                        <form action="{{ route('orders.details.destroy', [$order->order_id, $item->product_id]) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-medium cursor-pointer">Xóa & hoàn kho</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-5 py-4 text-center text-xs text-slate-400">Chưa có sản phẩm nào trong đơn.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- Modal: Add Detail -->
            <dialog id="dlg-add-detail-{{ $order->order_id }}" closedby="any" aria-labelledby="dlg-ad-t-{{ $order->order_id }}"
                class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h1 id="dlg-ad-t-{{ $order->order_id }}" class="font-semibold text-slate-900">Thêm sản phẩm vào đơn #{{ $order->order_id }}</h1>
                    <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                </div>
                <form action="{{ route('orders.details.store', $order->order_id) }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    <div>
                        <label for="ad-prod-{{ $order->order_id }}" class="block text-sm font-medium text-slate-700 mb-1">Sản phẩm *</label>
                        <select id="ad-prod-{{ $order->order_id }}" name="product_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                            @foreach ($products as $p)
                                <option value="{{ $p->product_id }}">{{ $p->product_name }} (Tồn: {{ $p->stock }} · {{ number_format($p->price, 0, ',', '.') }} đ)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="ad-qty-{{ $order->order_id }}" class="block text-sm font-medium text-slate-700 mb-1">Số lượng *</label>
                        <input id="ad-qty-{{ $order->order_id }}" type="number" name="quantity" min="1" value="1" required
                            class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Thêm vào đơn</button>
                    </div>
                </form>
            </dialog>

            <!-- Modal: Edit Order Address -->
            <dialog id="dlg-edit-order-{{ $order->order_id }}" closedby="any" aria-labelledby="dlg-eo-t-{{ $order->order_id }}"
                class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h1 id="dlg-eo-t-{{ $order->order_id }}" class="font-semibold text-slate-900">Sửa địa chỉ đơn #{{ $order->order_id }}</h1>
                    <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                </div>
                <form action="{{ route('orders.update', $order->order_id) }}" method="POST" class="p-5 space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label for="eo-addr-{{ $order->order_id }}" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ giao hàng *</label>
                        <input id="eo-addr-{{ $order->order_id }}" type="text" name="order_address" value="{{ $order->order_address }}" required autofocus
                            class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu</button>
                    </div>
                </form>
            </dialog>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-400">Chưa có đơn hàng nào.</div>
        @endforelse
    </div>

    <!-- Modal: Create Order with Detail Transaction -->
    <dialog id="dlg-add-order" closedby="any" aria-labelledby="dlg-add-order-title"
        class="m-auto w-full max-w-lg rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-order-title" class="font-semibold text-slate-900">Tạo đơn hàng mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('orders.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="no-cust" class="block text-sm font-medium text-slate-700 mb-1">Khách hàng *</label>
                    <select id="no-cust" name="customer_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($customers as $c)
                            <option value="{{ $c->customer_id }}">{{ $c->customer_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="no-staff" class="block text-sm font-medium text-slate-700 mb-1">Nhân viên xử lý *</label>
                    <select id="no-staff" name="staff_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($staffs as $s)
                            <option value="{{ $s->staff_id }}">{{ $s->staff_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label for="no-addr" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ giao hàng *</label>
                <input id="no-addr" type="text" name="order_address" required autocomplete="street-address"
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: 175 Tây Sơn, Đống Đa, Hà Nội">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label for="no-prod" class="block text-sm font-medium text-slate-700 mb-1">Sản phẩm đầu tiên *</label>
                    <select id="no-prod" name="product_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($products as $p)
                            <option value="{{ $p->product_id }}">{{ $p->product_name }} (Tồn: {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="no-qty" class="block text-sm font-medium text-slate-700 mb-1">Số lượng *</label>
                    <input id="no-qty" type="number" name="quantity" min="1" value="1" required
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">Tạo đơn & Trừ kho</button>
            </div>
        </form>
    </dialog>
@endsection
