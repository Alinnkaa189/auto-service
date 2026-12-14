<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Branch;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = Application::query()
            ->where('user_id', Auth::id())
            ->with(['branch', 'service', 'master', 'car', 'review'])
            ->latest('starts_at')
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        $branches = Branch::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        $cars = Auth::user()->cars()->orderBy('mark')->get();
        return view('applications.create', compact('branches', 'services', 'cars'));
    }

    public function store(StoreApplicationRequest $request)
    {
        if ($request->filled('car_id')) {
            $car = Auth::user()->cars()->findOrFail($request->integer('car_id'));
            $carId = $car->id;
        } else {
            $carId = Auth::user()->cars()->create([
                'mark' => $request->string('mark')->toString(),
                'model' => $request->string('model')->toString(),
            ])->id;
        }

        Application::create([
            'user_id' => Auth::id(),
            'branch_id' => $request->integer('branch_id'),
            'service_id' => $request->integer('service_id'),
            'master_id' => null,
            'car_id' => $carId,
            'starts_at' => $request->date('starts_at'),
            'payment_method' => $request->string('payment_method')->toString(),
            'status' => 'New',
        ]);

        return redirect()->route('applications.index')->with('success', 'Заявка создана. Главный мастер назначит исполнителя.');
    }

    public function show(Application $application)
    {
        $this->authorize('view', $application);
        $application->load(['branch', 'service', 'master', 'car', 'review']);
        return view('applications.show', compact('application'));
    }
}