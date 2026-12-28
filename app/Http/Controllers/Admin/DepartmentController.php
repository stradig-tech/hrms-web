<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    private function isHr(): bool
    {
        return auth('Hr')->check();
    }

    private function getView(string $view): string
    {
        return ($this->isHr() ? 'hr.' : 'admin.') . $view;
    }

    private function getRoute(string $name): string
    {
        return ($this->isHr() ? 'hr_admin.' : 'admin.') . $name;
    }

    private function notifyAdminIfHr(string $actionText): void
    {
        if (! $this->isHr()) {
            return;
        }

        $actorName = auth('Hr')->user()?->name ?? 'HR Admin';

        Notification::create([
            'type'         => 'department_update',
            'employee_id'  => null,
            'requested_by' => auth('Hr')->id(),
            'message'      => "{$actorName} {$actionText}",
            'status'       => 'approved',
        ]);
    }

    public function index()
    {
        $departments = Department::withCount('employees')->orderBy('name')->get();

        return view($this->getView('department.index'), compact('departments'));
    }

    public function create()
    {
        return view($this->getView('department.create'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:departments,name,NULL,id,deleted_at,NULL',
            'description' => 'nullable|string|max:1000',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $department = Department::create([
            'name'        => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'] ?? 'active',
        ]);

        $this->notifyAdminIfHr("added a new department: {$department->name}");

        return redirect()
            ->route($this->getRoute('department.index'))
            ->with('success', 'Department created successfully.');
    }

    /**
     * Quick inline department creation used directly inside the New Hire form.
     */
    public function quickStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:departments,name,NULL,id,deleted_at,NULL',
            'description' => 'nullable|string|max:1000',
        ]);

        $department = Department::create([
            'name'        => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'status'      => 'active',
        ]);

        $this->notifyAdminIfHr("added a new department during hiring: {$department->name}");

        return response()->json([
            'success'    => true,
            'message'    => "Department '{$department->name}' added and selected.",
            'department' => [
                'id'   => $department->id,
                'name' => $department->name,
            ],
        ], 201);
    }

    public function edit(int $id)
    {
        $department = Department::findOrFail($id);

        return view($this->getView('department.edit'), compact('department'));
    }

    public function update(Request $request, int $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:departments,name,' . $department->id . ',id,deleted_at,NULL',
            'description' => 'nullable|string|max:1000',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $department->update([
            'name'        => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'] ?? $department->status,
        ]);

        $this->notifyAdminIfHr("updated department: {$department->name}");

        return redirect()
            ->route($this->getRoute('department.index'))
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(int $id)
    {
        $department = Department::withCount('employees')->findOrFail($id);

        if ($department->employees_count > 0) {
            return redirect()
                ->route($this->getRoute('department.index'))
                ->with('error', "Cannot delete '{$department->name}' while {$department->employees_count} employee(s) are still assigned to it.");
        }

        $name = $department->name;
        $department->delete();

        $this->notifyAdminIfHr("removed empty department: {$name}");

        return redirect()
            ->route($this->getRoute('department.index'))
            ->with('success', 'Department deleted successfully.');
    }
}
