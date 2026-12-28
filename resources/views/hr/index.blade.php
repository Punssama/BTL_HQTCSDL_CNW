@extends('layouts.app')

@section('title', 'Phòng ban & Nhân sự')
@section('header', 'Phòng ban & Nhân sự')

@section('content')
    <div class="flex flex-wrap items-center justify-end gap-2">
        <button type="button" data-open-dialog="dlg-add-staff"
            class="px-4 min-h-[42px] rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 cursor-pointer">
            + Thêm nhân viên
        </button>
        <button type="button" data-open-dialog="dlg-add-dept"
            class="px-4 min-h-[42px] rounded-lg bg-white border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 cursor-pointer">
            + Thêm phòng ban
        </button>
        <button type="button" data-open-dialog="dlg-reassign"
            class="px-4 min-h-[42px] rounded-lg bg-amber-600 text-white text-sm font-medium hover:bg-amber-700 cursor-pointer">
            Bàn giao quản lý (Transaction)
        </button>
    </div>

    <!-- Departments Cards -->
    <section aria-label="Danh sách phòng ban" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($departments as $dept)
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono text-slate-400">#{{ $dept->department_id }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 tabular-nums">
                            {{ $dept->active_staff_count }} NV đang làm
                        </span>
                    </div>
                    <h2 class="mt-2 font-semibold text-slate-900">{{ $dept->department_name }}</h2>
                </div>
                <div class="flex justify-end gap-1.5 pt-2 border-t border-slate-100">
                    <button type="button" data-open-dialog="dlg-edit-dept-{{ $dept->department_id }}"
                        class="px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Sửa</button>
                    <form action="{{ route('hr.departments.destroy', $dept->department_id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 cursor-pointer">Xóa</button>
                    </form>
                </div>
            </div>

            <dialog id="dlg-edit-dept-{{ $dept->department_id }}" closedby="any" aria-labelledby="dlg-ed-t-{{ $dept->department_id }}"
                class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h1 id="dlg-ed-t-{{ $dept->department_id }}" class="font-semibold text-slate-900">Sửa phòng ban #{{ $dept->department_id }}</h1>
                    <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
                </div>
                <form action="{{ route('hr.departments.update', $dept->department_id) }}" method="POST" class="p-5 space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label for="ed-name-{{ $dept->department_id }}" class="block text-sm font-medium text-slate-700 mb-1">Tên phòng ban *</label>
                        <input id="ed-name-{{ $dept->department_id }}" type="text" name="department_name" value="{{ $dept->department_name }}" required autofocus
                            class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Lưu</button>
                    </div>
                </form>
            </dialog>
        @endforeach
    </section>

    <!-- Staffs Table -->
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-900">Nhân viên ({{ count($staffs) }})</h2>
        </div>
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Danh sách nhân viên">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Họ tên nhân viên</th>
                        <th class="px-4 py-3">Phòng ban</th>
                        <th class="px-4 py-3">Quản lý trực tiếp</th>
                        <th class="px-4 py-3">Trạng thái</th>
                        <th class="px-4 py-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($staffs as $s)
                        @php $isActive = $s->status_text === 'Đang làm việc'; @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">#{{ $s->staff_id }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $s->staff_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $s->department_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $s->manager_name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium whitespace-nowrap {{ $isActive ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $s->status_text }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button type="button" data-open-dialog="dlg-edit-staff-{{ $s->staff_id }}"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 cursor-pointer">Sửa</button>
                                <form action="{{ route('hr.staffs.destroy', $s->staff_id) }}" method="POST" class="inline">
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

    <!-- Modal: Add Department -->
    <dialog id="dlg-add-dept" closedby="any" aria-labelledby="dlg-add-dept-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-dept-title" class="font-semibold text-slate-900">Thêm phòng ban mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('hr.departments.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="new-dept-name" class="block text-sm font-medium text-slate-700 mb-1">Tên phòng ban *</label>
                <input id="new-dept-name" type="text" name="department_name" required autofocus
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: Phòng Chăm Sóc Khách Hàng">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Thêm</button>
            </div>
        </form>
    </dialog>

    <!-- Modal: Add Staff -->
    <dialog id="dlg-add-staff" closedby="any" aria-labelledby="dlg-add-staff-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-add-staff-title" class="font-semibold text-slate-900">Thêm nhân viên mới</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('hr.staffs.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label for="new-staff-name" class="block text-sm font-medium text-slate-700 mb-1">Họ tên nhân viên *</label>
                <input id="new-staff-name" type="text" name="staff_name" required autofocus
                    class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm" placeholder="VD: Phạm Minh Quân">
            </div>
            <div>
                <label for="new-staff-dept" class="block text-sm font-medium text-slate-700 mb-1">Phòng ban *</label>
                <select id="new-staff-dept" name="department_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    @foreach ($departments as $d)
                        <option value="{{ $d->department_id }}">{{ $d->department_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="new-staff-mgr" class="block text-sm font-medium text-slate-700 mb-1">Quản lý trực tiếp</label>
                <select id="new-staff-mgr" name="manager_id" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    <option value="">-- Không có --</option>
                    @foreach ($activeStaffs as $m)
                        <option value="{{ $m->staff_id }}">#{{ $m->staff_id }} {{ $m->staff_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium cursor-pointer">Thêm nhân viên</button>
            </div>
        </form>
    </dialog>

    <!-- Modal: Reassign Manager Transaction -->
    <dialog id="dlg-reassign" closedby="any" aria-labelledby="dlg-reassign-title"
        class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h1 id="dlg-reassign-title" class="font-semibold text-slate-900">Bàn giao quản lý & Cho nghỉ việc</h1>
            <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
        </div>
        <form action="{{ route('hr.staffs.reassign') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <p class="text-xs text-slate-600 bg-amber-50 border border-amber-200 rounded-lg p-3">
                Gọi Transaction <code>dbo.sp_DeactivateManagerAndReassign</code>: chuyển toàn bộ nhân viên cấp dưới sang quản lý mới và đánh dấu quản lý cũ nghỉ việc trong cùng 1 giao tác.
            </p>
            <div>
                <label for="old-mgr" class="block text-sm font-medium text-slate-700 mb-1">Quản lý cũ (sẽ nghỉ việc) *</label>
                <select id="old-mgr" name="old_manager_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    @foreach ($activeStaffs as $m)
                        <option value="{{ $m->staff_id }}">#{{ $m->staff_id }} {{ $m->staff_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="new-mgr" class="block text-sm font-medium text-slate-700 mb-1">Quản lý mới tiếp nhận *</label>
                <select id="new-mgr" name="new_manager_id" required class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                    @foreach ($activeStaffs as $m)
                        <option value="{{ $m->staff_id }}">#{{ $m->staff_id }} {{ $m->staff_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-dialog class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700 cursor-pointer">Hủy</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 text-white text-sm font-medium hover:bg-amber-700 cursor-pointer">Thực hiện bàn giao</button>
            </div>
        </form>
    </dialog>
    @foreach ($staffs as $s)
        @php $isActive = $s->status_text === 'Đang làm việc'; @endphp
        <dialog id="dlg-edit-staff-{{ $s->staff_id }}" closedby="any" aria-labelledby="dlg-esf-t-{{ $s->staff_id }}"
            class="m-auto w-full max-w-md rounded-2xl border border-slate-200 p-0 shadow-xl bg-white">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h1 id="dlg-esf-t-{{ $s->staff_id }}" class="font-semibold text-slate-900">Sửa nhân viên #{{ $s->staff_id }}</h1>
                <button type="button" data-close-dialog aria-label="Đóng" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">✕</button>
            </div>
            <form action="{{ route('hr.staffs.update', $s->staff_id) }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label for="esf-name-{{ $s->staff_id }}" class="block text-sm font-medium text-slate-700 mb-1">Họ tên *</label>
                    <input id="esf-name-{{ $s->staff_id }}" type="text" name="staff_name" value="{{ $s->staff_name }}" required autofocus
                        class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                </div>
                <div>
                    <label for="esf-dept-{{ $s->staff_id }}" class="block text-sm font-medium text-slate-700 mb-1">Phòng ban *</label>
                    <select id="esf-dept-{{ $s->staff_id }}" name="department_id" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        @foreach ($departments as $d)
                            <option value="{{ $d->department_id }}" @selected($d->department_id == $s->department_id)>{{ $d->department_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="esf-mgr-{{ $s->staff_id }}" class="block text-sm font-medium text-slate-700 mb-1">Quản lý trực tiếp</label>
                    <select id="esf-mgr-{{ $s->staff_id }}" name="manager_id" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="">-- Không có (Cấp cao nhất) --</option>
                        @foreach ($staffs as $m)
                            <option value="{{ $m->staff_id }}" @selected($m->staff_id == $s->manager_id)>#{{ $m->staff_id }} {{ $m->staff_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="esf-act-{{ $s->staff_id }}" class="block text-sm font-medium text-slate-700 mb-1">Trạng thái</label>
                    <select id="esf-act-{{ $s->staff_id }}" name="is_active" class="w-full min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm bg-white">
                        <option value="1" @selected($isActive)>Đang làm việc</option>
                        <option value="0" @selected(!$isActive)>Đã nghỉ việc</option>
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
