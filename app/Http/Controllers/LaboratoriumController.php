<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $labs = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($labs as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'daftar_lab'   => $labs,
            'total_pc'     => $total_pc,
            'filter_aktif' => 'Semua'
        ]);
    }

    // Menampilkan detail satu laboratorium berdasarkan kode_lab
    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode ' . $kode . ' tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // Memfilter daftar lab berdasarkan parameter status dari URL
    public function statusLab($status = 'Tersedia')
    {
        $labs = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($labs as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'daftar_lab'   => $labs,
            'total_pc'     => $total_pc,
            'filter_aktif' => ucfirst($status)
        ]);
    }
}
