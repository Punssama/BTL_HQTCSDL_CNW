@extends('layouts.app')

@section('title', 'Phiếu nhập hàng')
@section('header', 'Phiếu nhập hàng')

@section('content')
    <div class="flex items-center justify-between gap-3">
        <h2 class="font-semibold text-slate-900">Danh sách phiếu nhập ({{ count($receipts) }})</h2>
        <button type="button" data-open-dialog="dlg-add-purchase"
            class="px-4 min-h-[42px] rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer whitespace-nowrap">
            + Tạo phiếu nhập
        </button>
    </div>

    <div class="space-y-4">
        @forelse ($receipts as $r)
            @php $items = $details->get($r->purchase_receipt_id, collect()); @endphp
            <article class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3 bg-slate-50/60">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-base font-bold text-indigo-600">Phiếu nhập #{{ $r->purchase_receipt_id }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-200 text-slate-700 tabular-nums">
                                {{ \Carbon\Carbon::parse($r->purchase_date)->format('d/m/Y') }}
                            </span>
                            <span class="text-sm font-bold text-slate-900 tabular-nums">Tổng: {{ number_format($r->total_amount, 0, ',', '.') }} đ</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">
                            Nhà cung cấp: <strong class="text-slate-900">{{ $r->supplier_name }}</strong> ·
                            Nhân viên nhập: <strong class="text-slate-900">{{ $r->staff_name }}</strong>
                        </p>
                    </div>
                    <div class="flex gap-1.5 shrink-0">
                        <button type="button" data-open-dialog="dlg-add-pdetail-{{ $r->purchase_receipt_id }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100 cursor-pointer">+ Nhập thêm SP</button>
                        <form action="{{ route('purchases.destroy', $r->purchase_receipt_id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa phiếu</button>
                        </form>
                    </div>
                </div>

                <div class="table-wrapper" tabindex="0" role="region" aria-label="Chi tiết phiếu nhập #{{ $r->purchase_receipt_id }}">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-2.5">Sản phẩm</th>
                                <th class="px-4 py-2.5 text-right">Số lượng nhập</th>
                                <th class="px-4 py-2.5 text-right">Giá nhập</th>
                                <th class="px-5 py-2.5 text-right">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($items as $item)
                                <tr>
                                    <td class="px-5 py-2.5 font-medium text-slate-900">#{{ $item->product_id }} {{ $item->product_name }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums text-emerald-700 font-semibold">+{{ $item->quantity }}</td>
                                    <td class="px-4 py-2.5 text-right tabular-nums text-slate-600">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                                    <td class="px-5 py-2.5 text-right tabular-nums font-semibold text-slate-900">{{ number_format($item->line_total, 0, ',', '.') }} đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>

            <dialog id="dlg-add-pdetail-{{ $r->purchase_receipt_id }}" closedby="any" aria-labelledby="dlg-apd-t-{{ $r->purchase_receipt_id }}"
                class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h1 id="dlg-apd-t-{{ $r->purchase_receipt_id }}" class="font-semibold text-slate-900">Thêm sản phẩm vào phiếu #{{ $r->purchase_receipt_id }}</h1>
                    <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                </div>
                <form action="{{ route('purchases.details.store', $r->purchase_receipt_id) }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    <div>
                        <label for="apd-prod-{{ $r->purchase_receipt_id }}" class="block text-sm font-medium text-slate-700 mb-1">Sản phẩm *</label>
                        <select id="apd-prod-{{ $r->purchase_receipt_id }}" name="product_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                            @foreach ($products as $p)
                                <option value="{{ $p->product_id }}">{{ $p->product_name }} (Tồn hiện tại: {{ $p->stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="apd-qty-{{ $r->purchase_receipt_id }}" class="block text-sm font-medium text-slate-700 mb-1">Số lượng *</label>
                            <input id="apd-qty-{{ $r->purchase_receipt_id }}" type="number" name="quantity" min="1" value="5" required
                                class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                        </div>
                        <div>
                            <label for="apd-price-{{ $r->purchase_receipt_id }}" class="block text-sm font-medium text-slate-700 mb-1">Giá nhập (VNĐ) *</label>
                            <input id="apd-price-{{ $r->purchase_receipt_id }}" type="number" name="price" min="0" step="1000" value="1000000" required
                                class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Nhập kho</button>
                    </div>
                </form>
            </dialog>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-400">Chưa có phiếu nhập hàng nào.</div>
        @endforelse
    </div>

    <!-- Modal: Create Purchase Receipt Transaction -->
    <dialog id="dlg-add-purchase" closedby="any" aria-labelledby="dlg-add-pur-title"
        class="m-auto w-full max-w-lg rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-pur-title" class="font-semibold text-slate-900">Tạo phiếu nhập mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('purchases.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="npur-sup" class="block text-sm font-medium text-slate-700 mb-1">Nhà cung cấp *</label>
                    <select id="npur-sup" name="supplier_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->supplier_id }}">{{ $sup->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="npur-staff" class="block text-sm font-medium text-slate-700 mb-1">Nhân viên nhập *</label>
                    <select id="npur-staff" name="staff_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($staffs as $s)
                            <option value="{{ $s->staff_id }}">{{ $s->staff_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label for="npur-date" class="block text-sm font-medium text-slate-700 mb-1">Ngày nhập *</label>
                <input id="npur-date" type="date" name="purchase_date" value="{{ date('Y-m-d') }}" required
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
            </div>
            <div>
                <label for="npur-prod" class="block text-sm font-medium text-slate-700 mb-1">Sản phẩm nhập *</label>
                <select id="npur-prod" name="product_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    @foreach ($products as $p)
                        <option value="{{ $p->product_id }}">{{ $p->product_name }} (Tồn: {{ $p->stock }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="npur-qty" class="block text-sm font-medium text-slate-700 mb-1">Số lượng *</label>
                    <input id="npur-qty" type="number" name="quantity" min="1" value="5" required
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div>
                    <label for="npur-price" class="block text-sm font-medium text-slate-700 mb-1">Giá nhập (VNĐ) *</label>
                    <input id="npur-price" type="number" name="price" min="0" step="1000" value="1500000" required
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">Tạo phiếu & Cộng kho</button>
            </div>
        </form>
    </dialog>
@endsection
