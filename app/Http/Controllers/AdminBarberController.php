<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barber;
use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminBarberController extends Controller
{
    // Menampilkan daftar kapster
    public function index()
    {
        $barbers = Barber::all();
        return view('admin.barbers.index', compact('barbers'));
    }

    // Menghapus kapster
    public function destroy($id)
    {
        $barber = Barber::findOrFail($id);
        $barber->delete();
        
        return redirect()->route('admin.barbers.index')->with('success', 'Data Kapster berhasil dihapus!');
    }

    public function create()
    {
        $services = Service::all(); // Ambil semua data layanan dari DB
        return view('admin.barbers.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->has('specialist')) {
            $data['specialist'] = implode(', ', $request->specialist);
        }

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            
            // Menamai file: nama-barber-timestamp.ekstensi (timestamp agar tidak bentrok di browser)
            $filename = Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan langsung ke folder public/images/barbers
            $file->move(public_path('images/barbers'), $filename);
            
            $data['photo'] = $filename;
        }

        Barber::create($data);

        return redirect()->route('admin.barbers.index')->with('success', 'Kapster baru berhasil ditambahkan!');
    }
    // Menampilkan halaman form edit
    public function edit($id)
    {
        $barber = Barber::findOrFail($id);
        $services = Service::all(); // Ambil semua data layanan dari DB
        return view('admin.barbers.edit', compact('barber', 'services'));
    }

    // Memproses data yang diedit
    public function update(Request $request, $id)
    {
        $barber = Barber::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except(['_token', '_method']);

        if ($request->has('specialist')) {
            $data['specialist'] = implode(', ', $request->specialist);
        }

        if ($request->hasFile('photo')) {
            // Hapus foto lama di folder public jika ada
            if ($barber->photo && File::exists(public_path('images/barbers/' . $barber->photo))) {
                File::delete(public_path('images/barbers/' . $barber->photo));
            }

            $file = $request->file('photo');
            $filename = Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/barbers'), $filename);
            
            $data['photo'] = $filename;
        }

        $barber->update($data);

        return redirect()->route('admin.barbers.index')->with('success', 'Data Kapster berhasil diperbarui!');
    }

    // Fungsi khusus untuk menerima ketikan dari AJAX
    public function quickAddService(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration' => 'required|numeric' // Ini menerima angka desimal (misal 1.5 jam)
        ]);

        // Mengubah Jam menjadi Menit (Contoh: 1.5 * 60 = 90 menit)
        $durationInMinutes = $request->duration * 60;

        $service = \App\Models\Service::firstOrCreate(
            ['name' => trim($request->name)],
            [
                'price' => $request->price,
                'duration' => $durationInMinutes,
                'description' => '-'
            ]
        );

        return response()->json([
            'success' => true,
            'service' => $service
        ]);
    }
}