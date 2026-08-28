<?php

namespace App\Http\Controllers;

use App\Models\LokasiKantor;
use Illuminate\Http\Request;

class LokasiKantorController extends Controller
{
    public function index()
    {
        $lokasiList = LokasiKantor::orderByDesc('is_active')->orderBy('id')->get();
        return view('admin.lokasi-kantor.index', compact('lokasiList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:150'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:5', 'max:10000'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->has('is_active') ? (bool)$request->is_active : false;

        // Jika belum ada lokasi kantor sama sekali, jadikan aktif secara otomatis
        if (LokasiKantor::count() === 0) {
            $isActive = true;
        }

        if ($isActive) {
            LokasiKantor::query()->update(['is_active' => false]);
        }

        $validated['is_active'] = $isActive;

        LokasiKantor::create($validated);

        return to_route('admin.lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil ditambahkan.');
    }

    public function update(Request $request, LokasiKantor $lokasiKantor)
    {
        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:150'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:5', 'max:10000'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->has('is_active') ? (bool)$request->is_active : false;

        if ($isActive) {
            LokasiKantor::where('id', '!=', $lokasiKantor->id)->update(['is_active' => false]);
        }

        $validated['is_active'] = $isActive;
        $lokasiKantor->update($validated);

        return to_route('admin.lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil diperbarui.');
    }

    public function destroy(LokasiKantor $lokasiKantor)
    {
        if (LokasiKantor::count() <= 1) {
            return back()->withErrors(['error' => 'Minimal harus ada 1 lokasi kantor di sistem.']);
        }

        $wasActive = $lokasiKantor->is_active;
        $lokasiKantor->delete();

        // Jika lokasi aktif yang dihapus, aktifkan lokasi pertama yang tersisa
        if ($wasActive) {
            $nextActive = LokasiKantor::first();
            if ($nextActive) {
                $nextActive->update(['is_active' => true]);
            }
        }

        return to_route('admin.lokasi-kantor.index')->with('success', 'Lokasi kantor berhasil dihapus.');
    }

    public function setActive(LokasiKantor $lokasiKantor)
    {
        LokasiKantor::query()->update(['is_active' => false]);
        $lokasiKantor->update(['is_active' => true]);

        return to_route('admin.lokasi-kantor.index')->with('success', 'Lokasi kantor utama berhasil diaktifkan.');
    }
}
