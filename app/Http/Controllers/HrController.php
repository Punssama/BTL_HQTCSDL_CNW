<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrController extends Controller
{
    public function index()
    {
        $departments = DB::select('
            SELECT d.department_id, d.department_name,
                   dbo.fn_CountActiveStaffByDept(d.department_id) AS active_staff_count
            FROM dbo.departments d
            ORDER BY d.department_id
        ');

        $staffs = DB::table('vw_StaffDepartmentInfo')
            ->orderBy('staff_id')
            ->get();

        $activeStaffs = DB::table('staffs')
            ->where('is_active', 1)
            ->orderBy('staff_name')
            ->get();

        return view('hr.index', compact('departments', 'staffs', 'activeStaffs'));
    }

    public function storeDepartment(Request $request)
    {
        $data = $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        try {
            DB::table('departments')->insert([
                'department_name' => trim($data['department_name']),
            ]);

            return back()->with('success', 'Đã thêm phòng ban mới.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updateDepartment(Request $request, int $id)
    {
        $data = $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        try {
            DB::table('departments')->where('department_id', $id)->update([
                'department_name' => trim($data['department_name']),
            ]);

            return back()->with('success', "Đã cập nhật phòng ban #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyDepartment(int $id)
    {
        try {
            DB::table('departments')->where('department_id', $id)->delete();

            return back()->with('success', "Đã xóa phòng ban #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function storeStaff(Request $request)
    {
        $data = $request->validate([
            'staff_name' => 'required|string|max:250',
            'department_id' => 'required|integer',
            'manager_id' => 'nullable|integer',
        ]);

        try {
            DB::statement('EXEC dbo.sp_AddStaff ?, ?, ?', [
                $data['staff_name'],
                (int) $data['department_id'],
                $data['manager_id'] ? (int) $data['manager_id'] : null,
            ]);

            return back()->with('success', 'Đã thêm nhân viên mới qua sp_AddStaff.');
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function updateStaff(Request $request, int $id)
    {
        $data = $request->validate([
            'staff_name' => 'required|string|max:250',
            'department_id' => 'required|integer',
            'manager_id' => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        try {
            DB::table('staffs')->where('staff_id', $id)->update([
                'staff_name' => trim($data['staff_name']),
                'department_id' => (int) $data['department_id'],
                'manager_id' => $data['manager_id'] ? (int) $data['manager_id'] : null,
                'is_active' => (int) $data['is_active'],
            ]);

            return back()->with('success', "Đã cập nhật nhân viên #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function reassignManager(Request $request)
    {
        $data = $request->validate([
            'old_manager_id' => 'required|integer',
            'new_manager_id' => 'required|integer',
        ]);

        try {
            DB::statement('EXEC dbo.sp_DeactivateManagerAndReassign ?, ?', [
                (int) $data['old_manager_id'],
                (int) $data['new_manager_id'],
            ]);

            return back()->with('success', 'Đã bàn giao toàn bộ cấp dưới và cho quản lý cũ nghỉ việc (Transaction thành công).');
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }

    public function destroyStaff(int $id)
    {
        try {
            DB::table('staffs')->where('staff_id', $id)->delete();

            return back()->with('success', "Đã xóa nhân viên #{$id}.");
        } catch (QueryException $e) {
            return back()->with('error', $this->sqlErrorMessage($e));
        }
    }
}
