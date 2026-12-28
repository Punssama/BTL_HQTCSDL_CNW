@extends('layouts.app')

@section('title', 'Khách hàng & NCC')
@section('header', 'Khách hàng & Nhà cung cấp')

@section('content')
    <!-- Action bar + Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <search class="flex-1 max-w-md">
            <form action="{{ route('cs.index') }}" method="GET" class="flex gap-2">
                <label for="cs-search" class="sr-only">Tìm khách hàng theo tên hoặc địa chỉ</label>
                <input id="cs-search" type="search" name="q" value="{{ $keyword }}" placeholder="Tìm khách hàng theo tên hoặc địa chỉ..."
                    class="flex-1 min-h-[42px] rounded-lg border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400">
                <button type="submit" class="px-4 min-h-[42px] rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 cursor-pointer">Tìm</button>
                @if ($keyword !== '')
                    <a href="{{ route('cs.index') }}" class="inline-flex items-center px-3 min-h-[42px] rounded-lg border border-slate-300 bg-white text-sm text-slate-600 hover:bg-slate-50">Xóa lọc</a>
                @endif
            </form>
        </search>

        <div class="flex flex-wrap gap-2">
            <button type="button" data-open-dialog="dlg-add-customer"
                class="inline-flex items-center gap-2 px-4 min-h-[42px] rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">
                + Thêm khách hàng
            </button>
            <button type="button" data-open-dialog="dlg-add-supplier"
                class="inline-flex items-center gap-2 px-4 min-h-[42px] rounded-lg bg-white border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 cursor-pointer">
                + Nhà cung cấp
            </button>
            <button type="button" data-open-dialog="dlg-add-phone"
                class="inline-flex items-center gap-2 px-4 min-h-[42px] rounded-lg bg-white border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 cursor-pointer">
                + Số điện thoại
            </button>
        </div>
    </div>

    <!-- Customers Table -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-900">Khách hàng ({{ count($customers) }})</h2>
        </div>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách khách hàng">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Tên khách hàng</th>
                        <th class="px-4 py-3">Địa chỉ</th>
                        <th class="px-4 py-3 text-center">Số SĐT</th>
                        <th class="px-4 py-3">Trạng thái</th>
                        <th class="px-4 py-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($customers as $c)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">#{{ $c->customer_id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $c->customer_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $c->customer_address }}</td>
                            <td class="px-4 py-3 text-center tabular-nums">
                                <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $c->phone_count }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($c->is_active)
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-medium whitespace-nowrap">Hoạt động</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-xs font-medium whitespace-nowrap">Ngừng hoạt động</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button type="button" data-open-dialog="dlg-edit-customer-{{ $c->customer_id }}"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">
                                    Sửa
                                </button>
                                <form action="{{ route('cs.customers.destroy', $c->customer_id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">
                                        Xóa mềm
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Không tìm thấy khách hàng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Suppliers & Phones side-by-side -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Suppliers -->
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Nhà cung cấp ({{ count($suppliers) }})</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách nhà cung cấp">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Tên nhà cung cấp</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($suppliers as $sup)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-slate-500">#{{ $sup->supplier_id }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $sup->supplier_name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $sup->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $sup->is_active ? 'Hoạt động' : 'Ngừng' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                    <button type="button" data-open-dialog="dlg-edit-sup-{{ $sup->supplier_id }}"
                                        class="px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Sửa</button>
                                    <form action="{{ route('cs.suppliers.destroy', $sup->supplier_id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Phone Numbers -->
        <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">Danh bạ Số điện thoại ({{ count($phones) }})</h2>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách số điện thoại">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Số điện thoại</th>
                            <th class="px-4 py-3">Đối tượng</th>
                            <th class="px-4 py-3">Chủ sở hữu</th>
                            <th class="px-4 py-3 text-right">Xóa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($phones as $ph)
                            <tr>
                                <td class="px-4 py-3 font-mono font-semibold text-slate-900">{{ $ph->phone }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($ph->customer_id)
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-indigo-50 text-indigo-700 font-medium whitespace-nowrap">Khách hàng</span>
                                    @elseif ($ph->supplier_id)
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-amber-50 text-amber-700 font-medium whitespace-nowrap">Nhà cung cấp</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-sky-50 text-sky-700 font-medium whitespace-nowrap">Nhân viên</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $ph->customer_name ?? $ph->supplier_name ?? $ph->staff_name ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('cs.phones.destroy', $ph->phone_number_id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Modal: Add Customer -->
    <dialog id="dlg-add-customer" closedby="any" aria-labelledby="dlg-add-cust-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-cust-title" class="font-semibold text-slate-900">Thêm khách hàng mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('cs.customers.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="new-cust-name" class="block text-sm font-medium text-slate-700 mb-1">Tên khách hàng *</label>
                <input id="new-cust-name" type="text" name="customer_name" required autofocus autocomplete="name"
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: Nguyễn Văn A">
            </div>
            <div>
                <label for="new-cust-addr" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ *</label>
                <input id="new-cust-addr" type="text" name="customer_address" required autocomplete="street-address"
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: 175 Tây Sơn, Hà Nội">
            </div>
            <div>
                <label for="new-cust-phone" class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại đầu tiên (tùy chọn)</label>
                <input id="new-cust-phone" type="tel" name="phone" inputmode="tel" autocomplete="tel"
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: 0912345678 (tùy chọn)">
                <p class="mt-1 text-xs text-slate-500">Nếu nhập SĐT, hệ thống sẽ gọi Transaction <code>sp_customer_create_with_phone</code>.</p>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">Thêm khách hàng</button>
            </div>
        </form>
    </dialog>

    <!-- Modal: Add Supplier -->
    <dialog id="dlg-add-supplier" closedby="any" aria-labelledby="dlg-add-sup-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-sup-title" class="font-semibold text-slate-900">Thêm nhà cung cấp mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('cs.suppliers.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="new-sup-name" class="block text-sm font-medium text-slate-700 mb-1">Tên nhà cung cấp *</label>
                <input id="new-sup-name" type="text" name="supplier_name" required autofocus
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: Công ty TNHH Thiết bị ABC">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Thêm NCC</button>
            </div>
        </form>
    </dialog>

    <!-- Modal: Add Phone -->
    <dialog id="dlg-add-phone" closedby="any" aria-labelledby="dlg-add-phone-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-phone-title" class="font-semibold text-slate-900">Thêm số điện thoại</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('cs.phones.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="ph-val" class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại *</label>
                <input id="ph-val" type="tel" name="phone" required autofocus inputmode="tel"
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="09xxxxxxxx">
            </div>
            <div>
                <label for="ph-type" class="block text-sm font-medium text-slate-700 mb-1">Loại đối tượng *</label>
                <select id="ph-type" name="owner_type" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    <option value="customer">Khách hàng</option>
                    <option value="supplier">Nhà cung cấp</option>
                    <option value="staff">Nhân viên</option>
                </select>
            </div>
            <div>
                <label for="ph-owner-id" class="block text-sm font-medium text-slate-700 mb-1">Mã ID đối tượng *</label>
                <input id="ph-owner-id" type="number" name="owner_id" min="1" required value="1"
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                <p class="mt-1 text-xs text-slate-500">VD: Khách hàng #1..{{ count($customers) }}, NCC #1..{{ count($suppliers) }}, Nhân viên #1..{{ count($staffs) }}</p>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu SĐT</button>
            </div>
        </form>
    </dialog>
    <!-- Edit Dialogs (outside tables for valid HTML5) -->
    @foreach ($customers as $c)
        <dialog id="dlg-edit-customer-{{ $c->customer_id }}" closedby="any" aria-labelledby="dlg-ec-title-{{ $c->customer_id }}"
            class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h1 id="dlg-ec-title-{{ $c->customer_id }}" class="font-semibold text-slate-900">Sửa khách hàng #{{ $c->customer_id }}</h1>
                <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
            </div>
            <form action="{{ route('cs.customers.update', $c->customer_id) }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label for="ec-name-{{ $c->customer_id }}" class="block text-sm font-medium text-slate-700 mb-1">Tên khách hàng *</label>
                    <input id="ec-name-{{ $c->customer_id }}" type="text" name="customer_name" value="{{ $c->customer_name }}" required autofocus
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div>
                    <label for="ec-addr-{{ $c->customer_id }}" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ *</label>
                    <input id="ec-addr-{{ $c->customer_id }}" type="text" name="customer_address" value="{{ $c->customer_address }}" required
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div>
                    <label for="ec-act-{{ $c->customer_id }}" class="block text-sm font-medium text-slate-700 mb-1">Trạng thái</label>
                    <select id="ec-act-{{ $c->customer_id }}" name="is_active" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="1" @selected($c->is_active)>Hoạt động</option>
                        <option value="0" @selected(!$c->is_active)>Ngừng hoạt động</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 hover:bg-slate-50 cursor-pointer">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">Lưu thay đổi</button>
                </div>
            </form>
        </dialog>
    @endforeach

    @foreach ($suppliers as $sup)
        <dialog id="dlg-edit-sup-{{ $sup->supplier_id }}" closedby="any" aria-labelledby="dlg-es-title-{{ $sup->supplier_id }}"
            class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h1 id="dlg-es-title-{{ $sup->supplier_id }}" class="font-semibold text-slate-900">Sửa nhà cung cấp #{{ $sup->supplier_id }}</h1>
                <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
            </div>
            <form action="{{ route('cs.suppliers.update', $sup->supplier_id) }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label for="es-name-{{ $sup->supplier_id }}" class="block text-sm font-medium text-slate-700 mb-1">Tên nhà cung cấp *</label>
                    <input id="es-name-{{ $sup->supplier_id }}" type="text" name="supplier_name" value="{{ $sup->supplier_name }}" required autofocus
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div>
                    <label for="es-act-{{ $sup->supplier_id }}" class="block text-sm font-medium text-slate-700 mb-1">Trạng thái</label>
                    <select id="es-act-{{ $sup->supplier_id }}" name="is_active" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="1" @selected($sup->is_active)>Hoạt động</option>
                        <option value="0" @selected(!$sup->is_active)>Ngừng hoạt động</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endsection
