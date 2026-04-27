<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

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

        //1. Tangkap & Simpan otomatis ke MySQL
        Anggota::create([
            'nama'      => $request->nama,
            'nim'       => $request->nim,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alasan'    => $request->alasan
        ]);

        //2. Jika sukses, kembali ke halaman daftar
        return view('hasil_input', [
            'nama_input'   => $request->nama,
            'nim_input'    => $request->nim,
            'jenis_kelamin_input' => $request->jenis_kelamin,
            'alasan_area'  => $request->alasan
        ]);
    }
}
