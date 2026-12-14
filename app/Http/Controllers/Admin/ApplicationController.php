<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Service;
use App\Models\User;
use App\Services\ApplicationStatusService;
use App\Enums\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with(['user', 'master', 'branch', 'service', 'car'])->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->byStatus(ApplicationStatus::from($request->status));
        }
        if ($request->filled('master_id')) {
            $query->forMaster($request->integer('master_id'));
        }

        $applications = $query->get();
        $masters = User::where('role', 'master')->where('is_active', true)->get();
        $services = Service::orderBy('name')->get();
        $statuses = ApplicationStatus::options();

        return view('admin.applications.index', compact('applications', 'masters', 'services', 'statuses'));
    }

    public function assign(Request $request, Application $application, ApplicationStatusService $statusService)
    {
        $validated = $request->validate([
            'master_id' => ['required', 'integer', 'exists:users,id'],
        ], [
            'master_id.required' => 'Выберите мастера.',
            'master_id.exists' => 'Такого пользователя нет.',
        ]);

        $master = User::findOrFail($validated['master_id']);

        try {
            $statusService->change($application, ApplicationStatus::Assigned, $master, 'Назначен мастер: ' . $master->full_name);
            return redirect()->route('admin.applications.index')->with('success', 'Мастер "' . $master->full_name . '" назначен на заявку №' . $application->id . '.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function updateStatus(Request $request, Application $application, ApplicationStatusService $statusService)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::enum(ApplicationStatus::class)],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'status.required' => 'Выберите новый статус.',
            'status.enum' => 'Неизвестный статус.',
        ]);

        try {
            $target = ApplicationStatus::from($validated['status']);
            $master = $target === ApplicationStatus::Assigned ? $application->master : null;
            
            if ($target === ApplicationStatus::Assigned && !$master) {
                return back()->withErrors(['status' => 'Для назначения мастера используйте кнопку "Назначить".']);
            }

            $statusService->change($application, $target, master: $master, comment: $validated['comment'] ?? null);
            return back()->with('success', 'Статус заявки №' . $application->id . ' изменен на «' . $target->label() . '».');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
}