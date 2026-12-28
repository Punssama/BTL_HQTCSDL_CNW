@extends('layouts.app')

@section('title', 'Bán hàng tại quầy (POS)')
@section('header', 'Giao diện Bán hàng cho Nhân viên (POS)')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm text-slate-600">Lập đơn hàng nhiều sản phẩm cho khách hàng tại quầy / qua điện thoại, kèm ghi nhận thanh toán &amp; tự động trừ tồn kho.</p>
        </div>
        <a href="{{ route('orders.index') }}" class="px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50">
            ← Xem danh sách đơn hàng
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Product Picker -->
        <section class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">Kho sản phẩm sẵn bán</h2>
                <div class="flex gap-2">
                    <input id="pos-search" type="text" placeholder="Lọc nhanh tên sản phẩm..."
                        class="min-h-[38px] rounded-lg border border-slate-300 px-3 text-xs w-48">
                    <select id="pos-type-filter" class="min-h-[38px] rounded-lg border border-slate-300 px-2.5 text-xs bg-white">
                        <option value="">Tất cả loại</option>
                        @foreach ($productTypes as $pt)
                            <option value="{{ $pt->product_type_id }}">{{ $pt->product_type }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="pos-product-grid" class="p-4 grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[560px] overflow-y-auto">
                @foreach ($products as $p)
                    <div class="pos-product-card rounded-xl border border-slate-200 p-3.5 flex flex-col justify-between gap-3 hover:border-indigo-400 transition-colors"
                         data-name="{{ mb_strtolower($p->product_name) }}"
                         data-type="{{ $p->product_type_id }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-medium">{{ $p->product_type }}</span>
                                <span class="{{ $p->stock > 0 ? 'text-emerald-700 font-medium' : 'text-rose-600 font-semibold' }}">
                                    Tồn: {{ $p->stock }}
                                </span>
                            </div>
                            <div class="font-semibold text-sm text-slate-900 mt-1.5">{{ $p->product_name }}</div>
                            <div class="font-bold text-indigo-600 text-sm tabular-nums mt-0.5">{{ number_format($p->price, 0, ',', '.') }} đ</div>
                        </div>
                        <button type="button"
                            @disabled($p->stock <= 0)
                            onclick='posAddItem(@json($p->product_id), @json($p->product_name), @json((float) $p->price), @json((int) $p->stock))'
                            class="w-full py-2 rounded-lg text-xs font-semibold {{ $p->stock > 0 ? 'bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white cursor-pointer' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }} transition-colors">
                            {{ $p->stock > 0 ? '+ Thêm vào phiếu' : 'Hết hàng' }}
                        </button>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Right: Order Builder Form -->
        <aside class="lg:col-span-5 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-900 text-white flex items-center justify-between">
                <h2 class="font-semibold text-sm">Phiếu bán hàng (Nhân viên lập)</h2>
                <span id="pos-item-count" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-500 text-white">0 SP</span>
            </div>

            <form id="pos-form" action="{{ route('orders.pos.store') }}" method="POST" class="p-5 space-y-4">
                @csrf

                <!-- Selected Items -->
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <div id="pos-cart-empty" class="p-5 text-center text-xs text-slate-400">
                        Chưa chọn sản phẩm nào. Bấm <strong>+ Thêm vào phiếu</strong> bên trái.
                    </div>
                    <div id="pos-cart-list" class="divide-y divide-slate-100 max-h-56 overflow-y-auto hidden"></div>
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600">TỔNG TIỀN ĐƠN HÀNG</span>
                        <span id="pos-grand-total" class="text-base font-bold text-emerald-700 tabular-nums">0 đ</span>
                    </div>
                </div>

                <!-- Customer Mode -->
                <div class="space-y-2.5">
                    <label class="block text-xs font-semibold text-slate-700">Thông tin Khách hàng</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs cursor-pointer">
                            <input type="radio" name="customer_mode" value="existing" checked onchange="toggleCustomerMode(this.value)">
                            <span>Khách đã có</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs cursor-pointer">
                            <input type="radio" name="customer_mode" value="walkin" onchange="toggleCustomerMode(this.value)">
                            <span>Khách lẻ mới</span>
                        </label>
                    </div>

                    <div id="pos-existing-customer">
                        <select id="pos-customer-select" name="customer_id" onchange="syncCustomerAddress()"
                            class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-xs bg-white">
                            @foreach ($customers as $c)
                                <option value="{{ $c->customer_id }}" data-address="{{ $c->customer_address }}">
                                    #{{ $c->customer_id }} — {{ $c->customer_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="pos-walkin-customer" class="hidden grid grid-cols-2 gap-2">
                        <input type="text" name="walkin_name" placeholder="Tên khách hàng mới *"
                            class="min-h-[40px] rounded-lg border border-slate-300 px-3 text-xs">
                        <input type="text" name="walkin_phone" placeholder="Số điện thoại"
                            class="min-h-[40px] rounded-lg border border-slate-300 px-3 text-xs">
                    </div>
                </div>

                <div>
                    <label for="pos-address" class="block text-xs font-semibold text-slate-700 mb-1">Địa chỉ giao / nhận hàng *</label>
                    <input id="pos-address" type="text" name="order_address" required
                        value="{{ old('order_address', $customers->first()->customer_address ?? 'Mua trực tiếp tại cửa hàng') }}"
                        class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-xs">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NV lập đơn *</label>
                        <select name="staff_id" required class="w-full min-h-[40px] rounded-lg border border-slate-300 px-2.5 text-xs bg-white">
                            @foreach ($staffs as $s)
                                <option value="{{ $s->staff_id }}">{{ $s->staff_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Thanh toán *</label>
                        <select name="payment_method" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-2.5 text-xs bg-white">
                            <option value="COD">Tiền mặt / COD</option>
                            <option value="online_banking">Chuyển khoản</option>
                            <option value="credit_card">Quẹt thẻ</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Trạng thái *</label>
                        <select name="payment_status" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-2.5 text-xs bg-white">
                            <option value="paid">Đã thu tiền</option>
                            <option value="pending">Chưa thu (COD)</option>
                        </select>
                    </div>
                </div>

                <button type="submit"
                    class="w-full min-h-[44px] rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">
                    Xác nhận tạo đơn &amp; Xuất kho
                </button>
            </form>
        </aside>
    </div>

    <script>
        const posCart = new Map();

        function formatVnd(num) {
            return new Intl.NumberFormat('vi-VN').format(Math.round(num)) + ' đ';
        }

        function posAddItem(id, name, price, stock) {
            const existing = posCart.get(id);
            if (existing) {
                if (existing.qty < stock) {
                    existing.qty += 1;
                }
            } else {
                posCart.set(id, { id, name, price, stock, qty: 1 });
            }
            renderPosCart();
        }

        function posUpdateQty(id, qty) {
            const item = posCart.get(id);
            if (!item) return;
            const parsed = parseInt(qty, 10);
            if (isNaN(parsed) || parsed <= 0) {
                posCart.delete(id);
            } else {
                item.qty = Math.min(parsed, item.stock);
            }
            renderPosCart();
        }

        function posRemoveItem(id) {
            posCart.delete(id);
            renderPosCart();
        }

        function renderPosCart() {
            const emptyEl = document.getElementById('pos-cart-empty');
            const listEl = document.getElementById('pos-cart-list');
            const totalEl = document.getElementById('pos-grand-total');
            const countEl = document.getElementById('pos-item-count');

            if (posCart.size === 0) {
                emptyEl.classList.remove('hidden');
                listEl.classList.add('hidden');
                listEl.innerHTML = '';
                totalEl.textContent = '0 đ';
                countEl.textContent = '0 SP';
                return;
            }

            emptyEl.classList.add('hidden');
            listEl.classList.remove('hidden');

            let html = '';
            let grandTotal = 0;
            let totalQty = 0;
            let idx = 0;

            posCart.forEach((item) => {
                const line = item.price * item.qty;
                grandTotal += line;
                totalQty += item.qty;

                html += `
                    <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <div class="font-semibold text-slate-900 truncate">${item.name}</div>
                            <div class="text-slate-500 tabular-nums">${formatVnd(item.price)} · Thành tiền: <strong class="text-indigo-700">${formatVnd(line)}</strong></div>
                            <input type="hidden" name="items[${idx}][product_id]" value="${item.id}">
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <input type="number" name="items[${idx}][quantity]" value="${item.qty}" min="1" max="${item.stock}"
                                onchange="posUpdateQty(${item.id}, this.value)"
                                class="w-14 h-8 rounded border border-slate-300 px-1.5 text-center tabular-nums">
                            <button type="button" onclick="posRemoveItem(${item.id})"
                                class="h-8 px-2 rounded bg-rose-50 text-rose-600 hover:bg-rose-100 cursor-pointer">✕</button>
                        </div>
                    </div>
                `;
                idx++;
            });

            listEl.innerHTML = html;
            totalEl.textContent = formatVnd(grandTotal);
            countEl.textContent = totalQty + ' SP';
        }

        function toggleCustomerMode(mode) {
            document.getElementById('pos-existing-customer').classList.toggle('hidden', mode !== 'existing');
            document.getElementById('pos-walkin-customer').classList.toggle('hidden', mode !== 'walkin');
        }

        function syncCustomerAddress() {
            const sel = document.getElementById('pos-customer-select');
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.address) {
                document.getElementById('pos-address').value = opt.dataset.address;
            }
        }

        function filterPosProducts() {
            const q = (document.getElementById('pos-search').value || '').trim().toLowerCase();
            const typeId = document.getElementById('pos-type-filter').value;
            document.querySelectorAll('.pos-product-card').forEach((card) => {
                const matchName = !q || card.dataset.name.includes(q);
                const matchType = !typeId || card.dataset.type === typeId;
                card.classList.toggle('hidden', !(matchName && matchType));
            });
        }

        document.getElementById('pos-search').addEventListener('input', filterPosProducts);
        document.getElementById('pos-type-filter').addEventListener('change', filterPosProducts);
    </script>
@endsection
