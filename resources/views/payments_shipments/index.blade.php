@extends('layouts.app')

@section('title', 'Thanh toán & Vận đơn')
@section('header', 'Thanh toán & Vận đơn')

@section('content')
    <div class="flex flex-wrap items-center justify-end gap-2">
        <button type="button" data-open-dialog="dlg-add-payment"
            class="px-4 min-h-[42px] rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">
            + Tạo thanh toán
        </button>
        <button type="button" data-open-dialog="dlg-add-shipment"
            class="px-4 min-h-[42px] rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 cursor-pointer">
            + Tạo vận đơn
        </button>
    </div>

    <!-- Shipments Section -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-900">Vận đơn ({{ count($shipments) }})</h2>
        </div>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách vận đơn">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Vận đơn</th>
                        <th class="px-4 py-3">Đơn hàng & Địa chỉ</th>
                        <th class="px-4 py-3">Shipper</th>
                        <th class="px-4 py-3">Trạng thái</th>
                        <th class="px-4 py-3">Ghi chú</th>
                        <th class="px-4 py-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($shipments as $s)
                        @php
                            $shipBadge = match($s->status) {
                                'delivered' => 'bg-emerald-100 text-emerald-800',
                                'shipping' => 'bg-amber-100 text-amber-800',
                                'returned' => 'bg-purple-100 text-purple-800',
                                default => 'bg-rose-100 text-rose-800',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700">#{{ $s->shipment_id }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-indigo-600">Đơn #{{ $s->order_id }}</div>
                                <div class="text-xs text-slate-500">{{ $s->order_address }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $s->staff_name ?? 'Chưa gán' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $shipBadge }}">{{ $s->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600 max-w-xs truncate">{{ $s->description ?? '—' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                @if ($s->status === 'shipping')
                                    <form action="{{ route('ps.shipments.complete-cod', $s->shipment_id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-emerald-600 text-white hover:bg-emerald-700 cursor-pointer">
                                            Chốt COD
                                        </button>
                                    </form>
                                @endif
                                <button type="button" data-open-dialog="dlg-edit-ship-{{ $s->shipment_id }}"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Đổi TT</button>
                                <form action="{{ route('ps.shipments.destroy', $s->shipment_id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Payments Section -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-900">Thanh toán ({{ count($payments) }})</h2>
        </div>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách thanh toán">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Đơn hàng</th>
                        <th class="px-4 py-3">Phương thức</th>
                        <th class="px-4 py-3 text-right">Số tiền</th>
                        <th class="px-4 py-3">Trạng thái</th>
                        <th class="px-4 py-3">Ngày thanh toán</th>
                        <th class="px-4 py-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($payments as $pay)
                        @php
                            $payBadge = match($pay->status) {
                                'paid' => 'bg-emerald-100 text-emerald-800',
                                'pending' => 'bg-amber-100 text-amber-800',
                                'refunded' => 'bg-sky-100 text-sky-800',
                                default => 'bg-rose-100 text-rose-800',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">#{{ $pay->payment_id }}</td>
                            <td class="px-4 py-3 font-medium text-indigo-600">Đơn #{{ $pay->order_id }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $pay->method }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums">{{ number_format($pay->amount, 0, ',', '.') }} đ</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $payBadge }}">{{ $pay->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500 tabular-nums">
                                {{ $pay->paid_at ? \Carbon\Carbon::parse($pay->paid_at)->format('d/m/Y H:i') : 'Chưa thanh toán' }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button type="button" data-open-dialog="dlg-edit-pay-{{ $pay->payment_id }}"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Đổi TT</button>
                                <form action="{{ route('ps.payments.destroy', $pay->payment_id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal: Add Payment -->
    <dialog id="dlg-add-payment" closedby="any" aria-labelledby="dlg-add-pay-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-pay-title" class="font-semibold text-slate-900">Tạo giao dịch thanh toán</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('ps.payments.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="npay-order" class="block text-sm font-medium text-slate-700 mb-1">Đơn hàng *</label>
                <select id="npay-order" name="order_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    @foreach ($orders as $o)
                        <option value="{{ $o->order_id }}">Đơn #{{ $o->order_id }} — {{ $o->customer_name }} ({{ number_format($o->total_amount, 0, ',', '.') }} đ)</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="npay-method" class="block text-sm font-medium text-slate-700 mb-1">Phương thức *</label>
                    <select id="npay-method" name="method" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="COD">COD</option>
                        <option value="online_banking">online_banking</option>
                        <option value="credit_card">credit_card</option>
                    </select>
                </div>
                <div>
                    <label for="npay-status" class="block text-sm font-medium text-slate-700 mb-1">Trạng thái *</label>
                    <select id="npay-status" name="status" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="pending">pending</option>
                        <option value="paid">paid</option>
                        <option value="failed">failed</option>
                        <option value="refunded">refunded</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="npay-amount" class="block text-sm font-medium text-slate-700 mb-1">Số tiền (VNĐ) *</label>
                <input id="npay-amount" type="number" name="amount" min="1000" step="1000" value="1000000" required
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="npay-ref" class="block text-sm font-medium text-slate-700 mb-1">Mã GD (tùy chọn)</label>
                    <input id="npay-ref" type="text" name="txn_ref" placeholder="VD: VCB12345"
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div>
                    <label for="npay-card" class="block text-sm font-medium text-slate-700 mb-1">4 số cuối thẻ</label>
                    <input id="npay-card" type="text" name="credit_card_last4" maxlength="4" inputmode="numeric" placeholder="4242"
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Tạo thanh toán</button>
            </div>
        </form>
    </dialog>

    <!-- Modal: Add Shipment -->
    <dialog id="dlg-add-shipment" closedby="any" aria-labelledby="dlg-add-ship-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-ship-title" class="font-semibold text-slate-900">Tạo vận đơn mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('ps.shipments.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="nsh-order" class="block text-sm font-medium text-slate-700 mb-1">Đơn hàng *</label>
                <select id="nsh-order" name="order_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    @foreach ($orders as $o)
                        <option value="{{ $o->order_id }}">Đơn #{{ $o->order_id }} — {{ $o->customer_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="nsh-staff" class="block text-sm font-medium text-slate-700 mb-1">Nhân viên giao hàng</label>
                <select id="nsh-staff" name="staff_id" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    <option value="">-- Chưa phân công --</option>
                    @foreach ($staffs as $s)
                        <option value="{{ $s->staff_id }}">{{ $s->staff_name }} ({{ $s->shipment_count }} vận đơn)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="nsh-desc" class="block text-sm font-medium text-slate-700 mb-1">Ghi chú giao hàng</label>
                <input id="nsh-desc" type="text" name="description" placeholder="VD: Giao giờ hành chính"
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium cursor-pointer">Tạo vận đơn</button>
            </div>
        </form>
    </dialog>
    @foreach ($shipments as $s)
        <dialog id="dlg-edit-ship-{{ $s->shipment_id }}" closedby="any" aria-labelledby="dlg-esh-t-{{ $s->shipment_id }}"
            class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h1 id="dlg-esh-t-{{ $s->shipment_id }}" class="font-semibold text-slate-900">Cập nhật vận đơn #{{ $s->shipment_id }}</h1>
                <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
            </div>
            <form action="{{ route('ps.shipments.status', $s->shipment_id) }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PATCH')
                <div>
                    <label for="esh-st-{{ $s->shipment_id }}" class="block text-sm font-medium text-slate-700 mb-1">Trạng thái mới *</label>
                    <select id="esh-st-{{ $s->shipment_id }}" name="status" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach (['shipping', 'delivered', 'returned', 'cancelled'] as $st)
                            <option value="{{ $st }}" @selected($s->status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-500">Trigger sẽ chặn nếu đổi ngược từ đã kết thúc về <code>shipping</code>.</p>
                </div>
                <div>
                    <label for="esh-desc-{{ $s->shipment_id }}" class="block text-sm font-medium text-slate-700 mb-1">Ghi chú</label>
                    <input id="esh-desc-{{ $s->shipment_id }}" type="text" name="description" value="{{ $s->description }}"
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Cập nhật</button>
                </div>
            </form>
        </dialog>
    @endforeach

    @foreach ($payments as $pay)
        <dialog id="dlg-edit-pay-{{ $pay->payment_id }}" closedby="any" aria-labelledby="dlg-epay-t-{{ $pay->payment_id }}"
            class="m-auto w-full max-w-sm rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h1 id="dlg-epay-t-{{ $pay->payment_id }}" class="font-semibold text-slate-900">Đổi trạng thái thanh toán #{{ $pay->payment_id }}</h1>
                <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
            </div>
            <form action="{{ route('ps.payments.status', $pay->payment_id) }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PATCH')
                <div>
                    <label for="epay-st-{{ $pay->payment_id }}" class="block text-sm font-medium text-slate-700 mb-1">Trạng thái *</label>
                    <select id="epay-st-{{ $pay->payment_id }}" name="status" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach (['pending', 'paid', 'failed', 'refunded'] as $st)
                            <option value="{{ $st }}" @selected($pay->status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endsection
