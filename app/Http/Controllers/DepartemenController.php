<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::query()->latest()->get();

        return view('admin.departemen.index', compact('departemen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:departemen,nama'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        Departemen::create($validated);

        return to_route('admin.departemen.index')->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function update(Request $request, Departemen $departemen)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('departemen', 'nama')->ignore($departemen->id)],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $departemen->update($validated);

        return to_route('admin.departemen.index')->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Departemen $departemen)
    {
        $departemen->delete();

        return to_route('admin.departemen.index')->with('success', 'Departemen berhasil dihapus.');
    }
}
