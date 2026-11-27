<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $query = Service::query();

        if (in_array($category, ['mobil', 'motor'], true)) {
            $query->where('category', $category);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('service_name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $services = $query->orderByDesc('service_id')->get();

        return view('services.index', compact('services', 'category', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:mobil,motor'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan servis berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:mobil,motor'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan servis berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan servis berhasil dihapus.');
    }
}