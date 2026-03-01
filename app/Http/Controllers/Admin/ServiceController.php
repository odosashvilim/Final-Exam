<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // იგივე შენიშვნებია რაც Admin\PostController - ში.
    public function index() {
        $services = Service::latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create() {
        return view('admin.services.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'icon' => 'nullable|max:255',
        ]);
        Service::create($data);
        return redirect()->route('admin.services.index');
    }

    public function edit(Service $service) {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service) {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'icon' => 'nullable|max:255',
        ]);
        $service->update($data);
        return redirect()->route('admin.services.index');
    }

    public function destroy(Service $service) {
        $service->delete();
        return redirect()->route('admin.services.index');
    }
}
