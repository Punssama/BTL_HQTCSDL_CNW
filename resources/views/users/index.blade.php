@extends('layouts.app')

@section('title', 'Quản lý tài khoản')
@section('header', 'Quản lý tài khoản (dbo.users)')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-center gap-2">
            <select name="role" class="min-h-[40px] rounded-lg border border-slate-300 bg-white px-3 text-sm">
                <option value="">-- Tất cả vai trò --</option>
                @foreach ($allRoles as $rKey => $rInfo)
                    <option value="{{ $rKey }}" @selected($roleFilter === $rKey)>{{ $rInfo['label'] }} ({{ $rKey }})</option>
                @endforeach
            </select>
            <label class="inline-flex items-center gap-2 text-xs text-slate-600 px-2">
                <input type="checkbox" name="inactive" value="1" @checked($showInactive) class="rounded border-slate-300">
                Hiện cả tài khoản đang khóa
            </label>
            <button type="submit" class="px-3.5 min-h-[40px] rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 cursor-pointer">
                Lọc
            </button>
        </form>

        <button type="button" data-open-dialog="dlg-add-user"
            class="px-4 min-h-[42px] rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer whitespace-nowrap">
            + Tạo tài khoản mới
        </button>
    </div>

    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Danh sách tài khoản trong bảng <code>dbo.users</code> ({{ count($users) }})</h2>
        </div>

        <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách tài khoản người dùng">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Username &amp; Họ tên</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Vai trò (user_role)</th>
                        <th class="px-4 py-3">Trạng thái (is_active)</th>
                        <th class="px-4 py-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $u)
                        @php
                            $rInfo = $allRoles[$u->user_role] ?? null;
                            $isActive = (bool) $u->is_active;
                        @endphp
                        <tr class="hover:bg-slate-50/70 {{ ! $isActive ? 'opacity-60 bg-slate-50' : '' }}">
                            <td class="px-4 py-3 font-mono text-xs font-bold text-slate-800 whitespace-nowrap">#{{ $u->user_id }}</td>
                            <td class="px-4 py-3">
                                <div class="font-mono text-xs font-semibold text-indigo-700">{{ $u->user_name }}</div>
                                <div class="text-xs text-slate-700">{{ $u->full_name }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $u->email }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold border {{ $rInfo['badge'] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                    {{ $rInfo['short'] ?? $u->user_role }} ({{ $u->user_role }})
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($isActive)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Hoạt động (1)</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Đã khóa (0)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <button type="button" data-open-dialog="dlg-edit-user-{{ $u->user_id }}"
                                    class="px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">
                                    Sửa
                                </button>
                                @if (! $isActive)
                                    <form action="{{ route('users.restore', $u->user_id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100 cursor-pointer">
                                            Mở khóa
                                        </button>
                                    </form>
                                @elseif (($authSession['user_id'] ?? null) != $u->user_id)
                                    <form action="{{ route('users.destroy', $u->user_id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">
                                            Khóa
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                        <dialog id="dlg-edit-user-{{ $u->user_id }}" closedby="any"
                            class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
                            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                                <h3 class="font-semibold text-slate-900">Sửa tài khoản: {{ $u->user_name }}</h3>
                                <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                            </div>
                            <form action="{{ route('users.update', $u->user_id) }}" method="POST" class="p-5 space-y-3.5">
                                @csrf @method('PUT')
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Họ và tên *</label>
                                    <input type="text" name="full_name" value="{{ $u->full_name }}" required class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Email *</label>
                                    <input type="email" name="email" value="{{ $u->email }}" required class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-slate-700 mb-1">Vai trò *</label>
                                        <select name="user_role" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                                            @foreach ($allRoles as $rKey => $rVal)
                                                <option value="{{ $rKey }}" @selected($u->user_role === $rKey)>{{ $rVal['short'] }} ({{ $rKey }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-700 mb-1">Trạng thái *</label>
                                        <select name="is_active" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                                            <option value="1" @selected($isActive)>Hoạt động (1)</option>
                                            <option value="0" @selected(! $isActive)>Khóa (0)</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Đổi mật khẩu mới (bỏ trống nếu giữ nguyên)</label>
                                    <input type="password" name="new_password" minlength="6" placeholder="••••••" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm">
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu thay đổi</button>
                                </div>
                            </form>
                        </dialog>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Không có tài khoản nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal: Create User -->
    <dialog id="dlg-add-user" closedby="any" class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="font-semibold text-slate-900">Tạo tài khoản ứng dụng mới</h3>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('users.store') }}" method="POST" class="p-5 space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Họ và tên *</label>
                <input type="text" name="full_name" required class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Tên đăng nhập *</label>
                    <input type="text" name="user_name" required class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mật khẩu *</label>
                    <input type="password" name="password" required minlength="6" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" required class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Vai trò *</label>
                    <select name="user_role" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($allRoles as $rKey => $rVal)
                            <option value="{{ $rKey }}">{{ $rVal['short'] }} ({{ $rKey }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Trạng thái *</label>
                    <select name="is_active" class="w-full min-h-[40px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="1">Hoạt động (1)</option>
                        <option value="0">Khóa (0)</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Tạo tài khoản</button>
            </div>
        </form>
    </dialog>
@endsection
