<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        // Data dosen versi kamu sendiri
        $daftarDosen = [
            ['nama' => 'Dr. Aris Kurniawan', 'nip' => '19880101', 'matkul' => 'Algoritma'],
            ['nama' => 'Rosa Linda, M.T.', 'nip' => '19920512', 'matkul' => 'Sistem Operasi'],
            ['nama' => 'Hendra Wijaya, Ph.D', 'nip' => '19850320', 'matkul' => 'Kecerdasan Buatan'],
        ];

        return view('dosen.index', ['dosens' => $daftarDosen]);
    }
}