@extends('layouts.app')

@section('title', 'Sản phẩm')
@section('header', 'Danh mục & Sản phẩm')

@section('content')
    <!-- Summary + Filter + Actions -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-wider text-slate-500 font-medium">Tổng giá trị tồn kho</span>
            <p class="text-2xl font-bold text-indigo-600 tabular-nums">{{ number_format($inventoryValue, 0, ',', '.') }} đ</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <search>
                <form action="{{ route('products.index') }}" method="GET" class="flex flex-wrap gap-2">
                    <label for="prod-q" class="sr-only">Tìm sản phẩm</label>
                    <input id="prod-q" type="search" name="q" value="{{ $keyword }}" placeholder="Tìm tên sản phẩm..."
                        class="min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm w-48">
                    <label for="prod-type-filter" class="sr-only">Lọc theo danh mục</label>
                    <select id="prod-type-filter" name="type" class="min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="">Tất cả danh mục</option>
                        @foreach ($productTypes as $pt)
                            <option value="{{ $pt->product_type_id }}" @selected((string)$typeId === (string)$pt->product_type_id)>{{ $pt->product_type }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3.5 min-h-[42px] rounded-lg bg-slate-900 text-white text-sm font-medium cursor-pointer">Lọc</button>
                </form>
            </search>
            <button type="button" data-open-dialog="dlg-add-product"
                class="px-4 min-h-[42px] rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer whitespace-nowrap">
                + Thêm sản phẩm
            </button>
            <button type="button" data-open-dialog="dlg-add-type"
                class="px-4 min-h-[42px] rounded-lg bg-white border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 cursor-pointer whitespace-nowrap">
                + Danh mục
            </button>
        </div>
    </div>

    <!-- Product Types Chips -->
    <section aria-label="Danh mục sản phẩm" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach ($productTypes as $pt)
            <div class="bg-white rounded-xl border border-slate-200 px-4 py-3 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="font-semibold text-sm text-slate-900 truncate">{{ $pt->product_type }}</p>
                    <p class="text-xs text-slate-500">{{ $pt->product_count }} sản phẩm</p>
                </div>
                <div class="flex gap-1 shrink-0">
                    <button type="button" data-open-dialog="dlg-edit-type-{{ $pt->product_type_id }}"
                        class="px-2 py-1 rounded text-xs bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Sửa</button>
                    <form action="{{ route('products.types.destroy', $pt->product_type_id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-2 py-1 rounded text-xs bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa</button>
                    </form>
                </div>
            </div>

            <dialog id="dlg-edit-type-{{ $pt->product_type_id }}" closedby="any" aria-labelledby="dlg-et-t-{{ $pt->product_type_id }}"
                class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h1 id="dlg-et-t-{{ $pt->product_type_id }}" class="font-semibold text-slate-900">Sửa danh mục #{{ $pt->product_type_id }}</h1>
                    <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                </div>
                <form action="{{ route('products.types.update', $pt->product_type_id) }}" method="POST" class="p-5 space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label for="et-name-{{ $pt->product_type_id }}" class="block text-sm font-medium text-slate-700 mb-1">Tên danh mục *</label>
                        <input id="et-name-{{ $pt->product_type_id }}" type="text" name="product_type" value="{{ $pt->product_type }}" required autofocus
                            class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu</button>
                    </div>
                </form>
            </dialog>
        @endforeach
    </section>

    <!-- Products Table -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-900">Sản phẩm ({{ count($products) }})</h2>
        </div>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách sản phẩm">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Tên sản phẩm</th>
                        <th class="px-4 py-3">Danh mục</th>
                        <th class="px-4 py-3 text-right">Tồn kho</th>
                        <th class="px-4 py-3 text-right">Đơn giá</th>
                        <th class="px-4 py-3">Trạng thái</th>
                        <th class="px-4 py-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $p)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">#{{ $p->product_id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $p->product_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $p->product_type }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $p->stock <= 10 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                                    {{ $p->stock }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900 tabular-nums whitespace-nowrap">{{ number_format($p->price, 0, ',', '.') }} đ</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $p->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $p->is_active ? 'Đang bán' : 'Ngừng bán' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button type="button" data-open-dialog="dlg-edit-prod-{{ $p->product_id }}"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Sửa</button>
                                <form action="{{ route('products.destroy', $p->product_id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Không có sản phẩm nào phù hợp.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal: Add Product Type -->
    <dialog id="dlg-add-type" closedby="any" aria-labelledby="dlg-add-type-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-type-title" class="font-semibold text-slate-900">Thêm danh mục sản phẩm</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('products.types.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="new-type-name" class="block text-sm font-medium text-slate-700 mb-1">Tên danh mục *</label>
                <input id="new-type-name" type="text" name="product_type" required autofocus
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: Đồng hồ thông minh">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Thêm</button>
            </div>
        </form>
    </dialog>

    <!-- Modal: Add Product -->
    <dialog id="dlg-add-product" closedby="any" aria-labelledby="dlg-add-prod-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-prod-title" class="font-semibold text-slate-900">Thêm sản phẩm mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('products.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="np-type" class="block text-sm font-medium text-slate-700 mb-1">Danh mục *</label>
                <select id="np-type" name="product_type_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    @foreach ($productTypes as $pt)
                        <option value="{{ $pt->product_type_id }}">{{ $pt->product_type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="np-name" class="block text-sm font-medium text-slate-700 mb-1">Tên sản phẩm *</label>
                <input id="np-name" type="text" name="product_name" required autofocus
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: Apple Watch Series 10">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="np-stock" class="block text-sm font-medium text-slate-700 mb-1">Tồn kho ban đầu *</label>
                    <input id="np-stock" type="number" name="stock" min="0" value="10" required
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div>
                    <label for="np-price" class="block text-sm font-medium text-slate-700 mb-1">Đơn giá (VNĐ) *</label>
                    <input id="np-price" type="number" name="price" min="0" step="1000" value="1000000" required
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Thêm sản phẩm</button>
            </div>
        </form>
    </dialog>
    @foreach ($products as $p)
        <dialog id="dlg-edit-prod-{{ $p->product_id }}" closedby="any" aria-labelledby="dlg-ep-t-{{ $p->product_id }}"
            class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h1 id="dlg-ep-t-{{ $p->product_id }}" class="font-semibold text-slate-900">Sửa sản phẩm #{{ $p->product_id }}</h1>
                <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
            </div>
            <form action="{{ route('products.update', $p->product_id) }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label for="ep-type-{{ $p->product_id }}" class="block text-sm font-medium text-slate-700 mb-1">Danh mục *</label>
                    <select id="ep-type-{{ $p->product_id }}" name="product_type_id" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($productTypes as $pt)
                            <option value="{{ $pt->product_type_id }}" @selected($pt->product_type_id == $p->product_type_id)>{{ $pt->product_type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="ep-name-{{ $p->product_id }}" class="block text-sm font-medium text-slate-700 mb-1">Tên sản phẩm *</label>
                    <input id="ep-name-{{ $p->product_id }}" type="text" name="product_name" value="{{ $p->product_name }}" required autofocus
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="ep-stock-{{ $p->product_id }}" class="block text-sm font-medium text-slate-700 mb-1">Tồn kho *</label>
                        <input id="ep-stock-{{ $p->product_id }}" type="number" name="stock" min="0" value="{{ $p->stock }}" required
                            class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                    </div>
                    <div>
                        <label for="ep-price-{{ $p->product_id }}" class="block text-sm font-medium text-slate-700 mb-1">Đơn giá (VNĐ) *</label>
                        <input id="ep-price-{{ $p->product_id }}" type="number" name="price" min="0" step="1000" value="{{ (int)$p->price }}" required
                            class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                    </div>
                </div>
                <div>
                    <label for="ep-act-{{ $p->product_id }}" class="block text-sm font-medium text-slate-700 mb-1">Trạng thái</label>
                    <select id="ep-act-{{ $p->product_id }}" name="is_active" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="1" @selected($p->is_active)>Đang bán</option>
                        <option value="0" @selected(!$p->is_active)>Ngừng bán</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endsection
