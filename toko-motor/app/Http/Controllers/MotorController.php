<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    public function index()
    {
        $motors = Motor::latest()->paginate(12);
        return view('motors.index', compact('motors'));
    }

    public function show($id)
    {
        $motor = Motor::findOrFail($id);
        return view('motors.show', compact('motor'));
    }

    public function create()
    {
        return view('motors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'merk' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'warna' => 'required|string|max:50',
            'cc' => 'required|integer|min:50',
            'transmisi' => 'required|in:manual,matic',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('motors', 'public');
        }

        Motor::create($validated);

        return redirect()->route('motors.index')
            ->with('success', 'Motor berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $motor = Motor::findOrFail($id);
        return view('motors.edit', compact('motor'));
    }

    public function update(Request $request, $id)
    {
        $motor = Motor::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'merk' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'warna' => 'required|string|max:50',
            'cc' => 'required|integer|min:50',
            'transmisi' => 'required|in:manual,matic',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($motor->gambar) {
                Storage::disk('public')->delete($motor->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('motors', 'public');
        }

        $motor->update($validated);

        return redirect()->route('motors.index')
            ->with('success', 'Motor berhasil diupdate!');
    }

    public function destroy($id)
    {
        $motor = Motor::findOrFail($id);
        
        if ($motor->gambar) {
            Storage::disk('public')->delete($motor->gambar);
        }
        
        $motor->delete();

        return redirect()->route('motors.index')
            ->with('success', 'Motor berhasil dihapus!');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $motors = Motor::where('nama', 'like', "%{$query}%")
            ->orWhere('merk', 'like', "%{$query}%")
            ->orWhere('tipe', 'like', "%{$query}%")
            ->paginate(12);

        return view('motors.index', compact('motors', 'query'));
    }
}
