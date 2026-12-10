<?php

namespace App\Models;


class Laboratorium 
{
    private static $daftar_lab = [
        [
            'kode_lab'         => 'LAB-01',
            'nama_lab'         => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => '40 Unit PC Core i5, RAM 16GB, Proyektor Epson, AC Sentral, Papan Tulis Kaca, Wi-Fi Gigabit'
        ],
        [
            'kode_lab'         => 'LAB-02',
            'nama_lab'         => 'Lab Jaringan Komputer & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc'     => 35,
            'status'           => 'Tersedia',
            'fasilitas'        => '35 Unit PC Linux/Windows Dual Boot, Router Cisco, Switch Manageable, Crimping Tools, LAN Tester'
        ],
        [
            'kode_lab'         => 'LAB-03',
            'nama_lab'         => 'Lab Kecerdasan Buatan & Data Science',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc'     => 30,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '30 Unit PC Workstation RTX 4060, RAM 32GB, Server GPU Lokal, Smart TV 65 Inch'
        ],
        [
            'kode_lab'         => 'LAB-04',
            'nama_lab'         => 'Lab Rekayasa Perangkat Lunak & Web',
            'penanggung_jawab' => 'Ahmad Fauzi, S.Kom., M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => '40 Unit PC Core i7, Monitor Dual Screen, Laragon & Docker Pre-installed, Sound System'
        ],
        [
            'kode_lab'         => 'LAB-05',
            'nama_lab'         => 'Lab Multimedia & Teknologi Imersif (AR/VR)',
            'penanggung_jawab' => 'Dian Pratama, S.Sn., M.Ds.',
            'kapasitas_pc'     => 25,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '25 Unit PC High-Spec Rendering, Headset Meta Quest 3, Drawing Tablet Wacom, Green Screen Studio'
        ],
    ];

    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            if (stripos($lab['status'], $status) !== false) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}
