@extends('layouts.app')

@section('title', 'Phân quyền ứng dụng & Session')
@section('header', 'Phân quyền ứng dụng (App RBAC) & Phiên Session')

@section('content')
    <!-- Current Session Card -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-semibold text-slate-900">Thông tin Phiên đăng nhập hiện tại (Laravel Session)</h2>
                <p class="text-xs text-slate-500">Phân quyền được thực thi hoàn toàn tại tầng Ứng dụng dựa trên <code>session('username')</code> và <code>session('role')</code> (không dùng phân quyền CSDL).</p>
            </div>
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 cursor-pointer">
                    Đăng xuất &amp; Hủy Session
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                <div class="text-slate-500">session('username')</div>
                <div class="font-mono font-bold text-indigo-700 text-sm mt-1">{{ $authSession['username'] ?? '—' }}</div>
            </div>
            <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                <div class="text-slate-500">session('role')</div>
                <div class="mt-1 flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold border {{ $activeRole['badge'] ?? '' }}">
                        {{ $authSession['role'] ?? '—' }}
                    </span>
                    <span class="text-slate-700 font-medium">{{ $activeRole['label'] ?? '' }}</span>
                </div>
            </div>
            <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                <div class="text-slate-500">Họ tên / Email</div>
                <div class="font-semibold text-slate-800 mt-1 truncate">{{ $authSession['full_name'] ?? '—' }}</div>
                <div class="text-[11px] text-slate-500 truncate">{{ $authSession['email'] ?? '' }}</div>
            </div>
            <div class="rounded-lg bg-slate-50 border border-slate-200 p-3">
                <div class="text-slate-500">Session ID / Thời điểm</div>
                <div class="font-mono text-[11px] text-slate-700 mt-1 truncate" title="{{ $authSession['session_id'] ?? '' }}">{{ substr((string) ($authSession['session_id'] ?? ''), 0, 18) }}…</div>
                <div class="text-[11px] text-slate-500">{{ $authSession['logged_in_at'] ?? '—' }}</div>
            </div>
        </div>
    </section>

    <!-- 5 Application Roles Overview -->
    <section>
        <div class="flex items-center justify-between gap-2 mb-3">
            <h2 class="font-semibold text-slate-900">5 Vai trò Phân quyền Ứng dụng (<code>dbo.users.user_role</code>)</h2>
            @if (\App\Services\RbacPolicy::can($authSession['role'] ?? null, 'users', 'read'))
                <a href="{{ route('users.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Quản lý bảng dbo.users →</a>
            @endif
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($roles as $key => $r)
                @php $isCurrent = ($authSession['role'] ?? null) === $key; @endphp
                <div class="bg-white rounded-xl border {{ $isCurrent ? 'border-indigo-500 ring-2 ring-indigo-100' : 'border-slate-200' }} p-4 shadow-xs flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-slate-900">{{ $r['label'] }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap {{ $r['badge'] }}">{{ $key }}</span>
                        </div>
                        <p class="mt-2 text-xs text-slate-600 leading-relaxed">{{ $r['summary'] }}</p>
                    </div>
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Số tài khoản: <strong class="text-slate-900">{{ $userCounts[$key] ?? 0 }}</strong></span>
                        @if ($isCurrent)
                            <span class="font-semibold text-indigo-600">● Phiên hiện tại</span>
                        @else
                            <span class="text-slate-400">Trang mặc định: <code>{{ $r['home_route'] }}</code></span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Application RBAC Matrix -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-900">Ma trận Phân quyền theo Ứng dụng (<code>config/rbac.php</code> · <code>RbacPolicy</code>)</h2>
        </div>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Ma trận phân quyền ứng dụng">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Phân hệ (Module)</th>
                        @foreach ($roles as $rKey => $rInfo)
                            <th class="px-3 py-3 text-center">{{ $rInfo['short'] }}<div class="font-mono text-[10px] font-normal lowercase text-slate-400">{{ $rKey }}</div></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($modules as $mKey => $mLabel)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-2.5 font-medium text-slate-800 whitespace-nowrap">
                                {{ $mLabel }} <span class="font-mono text-[11px] text-slate-400">({{ $mKey }})</span>
                            </td>
                            @foreach ($roles as $rKey => $rInfo)
                                @php $perms = $rInfo['permissions'][$mKey] ?? []; @endphp
                                <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                    @if (empty($perms))
                                        <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-600 font-semibold">Chặn</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-mono font-semibold">
                                            {{ strtoupper(implode('/', array_map(fn($p) => substr($p, 0, 1), $perms))) }}
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-2.5 bg-slate-50 border-t border-slate-100 text-[11px] text-slate-500">
            Ký hiệu: <code>R</code> = Read (Xem), <code>C</code> = Create (Thêm), <code>U</code> = Update (Sửa), <code>D</code> = Delete (Xóa).
        </div>
    </section>

    <!-- Live Application RBAC Policy Test Runner -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-slate-900">Kiểm thử Phân quyền Tầng Ứng dụng</h2>
                <p class="text-xs text-slate-500">Chạy 10 kịch bản kiểm tra <code>RbacPolicy::can($role, $module, $action)</code> cho cả 5 vai trò.</p>
            </div>
            <form action="{{ route('rbac.test') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-4 min-h-[42px] rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 cursor-pointer whitespace-nowrap">
                    ▶ Chạy 10 bài test App RBAC
                </button>
            </form>
        </div>

        @if (!empty($testResults))
            <div class="table-wrapper" tabindex="0" role="region" aria-label="Kết quả kiểm thử phân quyền ứng dụng">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Vai trò</th>
                            <th class="px-4 py-3">Module / Action</th>
                            <th class="px-4 py-3">Kịch bản kiểm thử</th>
                            <th class="px-4 py-3">Kỳ vọng</th>
                            <th class="px-4 py-3">Kết quả</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($testResults as $t)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-2.5 font-mono text-xs text-slate-500">{{ $t['id'] }}</td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    <span class="font-semibold text-xs text-slate-900">{{ $t['role_label'] }}</span>
                                    <span class="font-mono text-[11px] text-slate-500">({{ $t['role'] }})</span>
                                </td>
                                <td class="px-4 py-2.5 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $t['module'] }} · {{ $t['action'] }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-700">{{ $t['desc'] }}</td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t['expected'] === 'ALLOW' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $t['expected'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t['passed'] ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-900' }}">
                                        {{ $t['passed'] ? 'PASS (' . $t['actual'] . ')' : 'FAIL (' . $t['actual'] . ')' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-sm text-slate-500">
                Bấm nút <strong>▶ Chạy 10 bài test App RBAC</strong> để kiểm chứng chính sách phân quyền ứng dụng.
            </div>
        @endif
    </section>
@endsection
