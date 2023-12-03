<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bagian;
use App\Models\Indek;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index');
    }

    public function kritikSaran()
    {

        $data_indeks = Indek::all();
        return view('home.kritik-saran', compact('data_indeks'));
    }

    public function kritikSaranStore(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'jenis_rawat' => 'required',
            'bagian' => 'required',
            'indikator' => 'required',
            'saran_kritik' => 'required',
        ]);

        Feedback::create([
            'name' => $request->nama_lengkap,
            'jenis_rawat' => $request->jenis_rawat,
            'saran_kritik' => $request->saran_kritik,
            'bagian_id' => $request->bagian,
            'indek_id' => $request->indikator,
        ]);

        return redirect()->route('kritik-saran.success')->with('success', 'Kritik dan saran berhasil dikirim');
    }

    public function ApiRawatInapBagian()
    {
        if (DB::table('bagians')->count() > 0) {
            // cek data yang ada kata kunci pendafataran, farmasi, kasir, ruangan
            // cek apakah ada data dengan kata kunci tersebut
            if (DB::table('bagians')->whereIn('name', ['pendaftaran', 'farmasi', 'kasir', 'ruangan'])->get() != null) {
                // jika ada maka tampilkan data tersebut
                $data_bagians = DB::table('bagians')->whereIn('name', ['pendaftaran', 'farmasi', 'kasir', 'ruangan'])->get();
                return response()->json([
                    'status' => 'success',
                    'data' => $data_bagians
                ]);
            } else {

                return response()->json([
                    'status' => 'tidak ada data',

                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Data bagian tidak ditemukan'
            ]);
        }
    }

    public function ApiRawatJalanBagian()
    {
        if (DB::table('bagians')->count() > 0) {
            // cek data yang ada kata kunci pendafataran, farmasi, kasir, ruangan, IGD Laboratorium, Poli
            // cek apakah ada data dengan kata kunci tersebut
            if (DB::table('bagians')->whereIn('name', ['pendaftaran', 'farmasi', 'kasir', 'IGD Laboratorium', 'Poli'])->get() != null) {
                // jika ada maka tampilkan data tersebut
                $data_bagian_rawat_jalan = DB::table('bagians')->whereIn('name', ['pendaftaran', 'farmasi', 'kasir', 'IGD Laboratorium', 'Poli'])->get();
                return response()->json([
                    'status' => 'success',
                    'data' => $data_bagian_rawat_jalan
                ]);
            } else {

                return response()->json([
                    'status' => 'tidak ada data',
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Data bagian tidak ditemukan'
            ]);
        }
    }

    public function identitasKuisioner()
    {
        return view('home.identitas-kuisioner');
    }

    public function identitasKuisionerStore(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'jenis_rawat' => 'required',
            'bagian' => 'required',
        ]);

        $request->session()->put('nama_lengkap', $request->nama_lengkap);
        $request->session()->put('jenis_rawat', $request->jenis_rawat);
        $request->session()->put('bagian', $request->bagian);

        return redirect()->route('kuisioner');
    }

    public function kuisioner()
    {
        if (Db::table('indeks')->count() > 0) {
            $data_indeks = DB::table('indeks')->get();
            return view('home.kuisioner', compact('data_indeks'));
        } else {
            return redirect()->route('home')->with('error', 'Data indeks tidak ditemukan');
        }
        return view('home.kuisioner', compact('data_indeks'));
    }
}
