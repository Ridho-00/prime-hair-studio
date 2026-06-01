<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration' => 'required|numeric', // Menggunakan satuan menit
            'description' => 'nullable|string',
            'is_transfer_enabled' => 'required|boolean',
            'transfer_disabled_reason' => 'nullable|string|max:255'
        ]);

        Service::create($request->all());

        return redirect()->route('admin.services.index')->with('success', 'Layanan baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration' => 'required|numeric',
            'description' => 'nullable|string',
            'is_transfer_enabled' => 'required|boolean',
            'transfer_disabled_reason' => 'nullable|string|max:255'
        ]);

        $service->update($request->all());

        return redirect()->route('admin.services.index')->with('success', 'Data Layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        
        try {
            $service->delete();
            return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('admin.services.index')->with('error', 'Layanan ini tidak bisa dihapus karena sedang terkait dengan jadwal booking pelanggan yang ada!');
            }
            return redirect()->route('admin.services.index')->with('error', 'Terjadi kesalahan saat menghapus layanan.');
        }
    }
}