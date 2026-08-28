<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Departemen;
use App\Models\LokasiKantor;

class MasterDataController extends Controller
{
    public function index()
    {
        return view('admin.master-data.index', [
            'totalKaryawan' => User::count(),
            'karyawanAktif' => User::where('status', 'aktif')->count(),
            'totalDepartemen' => Departemen::count(),
            'totalLokasi' => LokasiKantor::count(),
        ]);
    }
}
