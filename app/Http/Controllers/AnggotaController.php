<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function pengurusInti(){
        $pengurus_inti = [
            'Ketua Umum' => 'Teguh Prayoga',
            'Wakil Ketua Umum' => 'M. Tito Hidaya Akbar',
            'Sekretaris 1' => 'Seprha Rinda Caesaria',
            'Sekretaris 2' => 'Laura Amelia',
            'Bendahara 1' => 'Syariatul Aslamiyah',
            'Bendahara 2' => 'Andina Yulia Rahma'
        ];

        return view('formatur_inti', compact('pengurus_inti'));
    }

    public function daftar(Request $request){
        $nama_input = $request->input('nama');
        $nim_input = $request->input('nim');
        $alasan_area = $request->input('area');

        return view('hasil_input', compact('nama_input', 'nim_input', 'alasan_area'));
    }
}
