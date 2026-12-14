<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMasterRequest;
use App\Models\Service;
use App\Models\User;

class MasterController extends Controller
{
    public function index()
    {
        $masters = User::where('role', 'master')->with('specializations')->orderBy('full_name')->get();
        return view('admin.masters.index', compact('masters'));
    }

    public function create()
    {
        $services = Service::orderBy('name')->get();
        return view('admin.masters.create', compact('services'));
    }

    public function store(StoreMasterRequest $request)
    {
        $master = User::create([
            'login' => $request->string('login')->toString(),
            'full_name' => $request->string('full_name')->toString(),
            'phone' => $request->string('phone')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => bcrypt($request->string('password')->toString()),
            'role' => 'master',
            'is_active' => true,
        ]);

        $master->specializations()->sync($request->input('service_ids', []));
        return redirect()->route('admin.masters.index')->with('success', 'Мастер ' . $master->full_name . ' добавлен.');
    }

    public function toggleActive(User $master)
    {
        abort_unless($master->isMaster(), 404);
        $master->update(['is_active' => ! $master->is_active]);
        return back()->with('success', $master->is_active ? 'Мастер активирован.' : 'Мастер деактивирован.');
    }
}