<?php

namespace App\Http\Controllers\Master;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\ApplicationStatusService;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = Application::forMaster(auth()->id())
            ->with(['client', 'car', 'service', 'branch', 'review'])
            ->byStatus($request->filled('status') ? ApplicationStatus::tryFrom($request->input('status')) : null)
            ->orderByRaw("CASE status WHEN 'InProgress' THEN 0 WHEN 'Assigned' THEN 1 WHEN 'Completed' THEN 2 ELSE 3 END")
            ->latest('starts_at')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Application::forMaster(auth()->id())->count(),
            'assigned' => Application::forMaster(auth()->id())->where('status', 'Assigned')->count(),
            'inprogress' => Application::forMaster(auth()->id())->where('status', 'InProgress')->count(),
            'completed' => Application::forMaster(auth()->id())->where('status', 'Completed')->count(),
        ];

        return view('master.applications.index', compact('applications', 'counts'));
    }

    public function start(Application $application, ApplicationStatusService $statusService)
    {
        $this->authorize('updateStatus', $application);
        $statusService->change($application, ApplicationStatus::InProgress);
        return back()->with('success', 'Заявка №' . $application->id . ' взята в работу.');
    }

    public function complete(Application $application, ApplicationStatusService $statusService)
    {
        $this->authorize('updateStatus', $application);
        if ($application->status !== ApplicationStatus::InProgress) {
            return back()->withErrors(['status' => 'Сначала возьмите заявку в работу.']);
        }
        $statusService->change($application, ApplicationStatus::Completed);
        return back()->with('success', 'Заявка №' . $application->id . ' завершена.');
    }
}