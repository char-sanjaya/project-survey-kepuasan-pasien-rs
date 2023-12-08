<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bagian;
use App\Models\Indek;
use App\Models\Feedback;
use App\Models\Kuisioner;
use App\Models\IdentitasKuisioner;
use App\Models\Jawaban;
use App\Models\RespondenKuisioner;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
        $dt = new Carbon();
        $dt->TimeZone('Asia/Jakarta');
        $time_now = $dt->toDateTimeString();
        // get day month year from time stamp
        $day_now = date('d', strtotime($time_now));
        $month_now = date('m', strtotime($time_now));
        $year_now = date('Y', strtotime($time_now));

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
            'created_at' => $time_now,
            'updated_at' => $time_now,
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
        $dt = new Carbon();
        $dt->TimeZone('Asia/Jakarta');
        $time_now = $dt->toDateTimeString();
        // get day month year from time stamp
        $day_now = date('d', strtotime($time_now));
        $month_now = date('m', strtotime($time_now));
        $year_now = date('Y', strtotime($time_now));

        $request->validate([
            'nama_lengkap' => 'required',
            'nomor_telepon' => 'required',
            'jenis_rawat' => 'required',
            'bagian' => 'required',
            'jenis_tanggungan' => 'required',
        ]);

        IdentitasKuisioner::create([
            'nama_lengkap' => $request->nama_lengkap,
            'no_telepon' => $request->nomor_telepon,
            'jenis_rawat' => $request->jenis_rawat,
            'bagian_id' => $request->bagian,
            'jenis_tanggungan' => $request->jenis_tanggungan,
            'created_at' => $time_now,
            'updated_at' => $time_now,
        ]);

        $get_id = IdentitasKuisioner::where('nama_lengkap', $request->nama_lengkap)->get('id');
        $data_kuisioner_pertama = DB::table('kuisioners')->orderBy('indeks_id', 'asc')->first();


        // store session identitas kuisioner
        session([
            'identitas_kuisioner_id' => $get_id[0]->id,
        ]);


        return redirect()->route('kuisioner', [$data_kuisioner_pertama->id, $get_id[0]->id])->with('success', 'Identitas kuisioner berhasil disimpan');
    }

    public function kuisionerApi()
    {
        $data_kuisioner_id = DB::table('kuisioners')->orderBy('indeks_id', 'asc')->get('id');


        if ($data_kuisioner_id->count() > 0) {
            return response()->json([
                'status' => 'success',
                'data' => $data_kuisioner_id
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Data indeks tidak ditemukan'
            ]);
        }
    }

    public function kuisioner($id, $user_id)
    {
        // cek apakah kuisioner ada atau tidak
        if (Kuisioner::all()->count() == 0) {
            return redirect()->route('kosong')->with('error', 'Kuisioner tidak ditemukan / belum di inputkan');
        } else {
            if (Kuisioner::find($id) == null) {
                return redirect()->route('kosong')->with('error', 'Kuisioner tidak ditemukan / belum di inputkan');
            } else {
                $data_kuisioner = Kuisioner::find($id);
                $user_id = $user_id;
                $jawabans = Jawaban::all();

                return view('home.kuisioner', compact('data_kuisioner', 'jawabans', 'user_id'));
            }
        }
    }

    public function kuisionerStore(Request $request)
    {
        $dt = new Carbon();
        $dt->TimeZone('Asia/Jakarta');
        $time_now = $dt->toDateTimeString();
        // get day month year from time stamp
        $day_now = date('d', strtotime($time_now));
        $month_now = date('m', strtotime($time_now));
        $year_now = date('Y', strtotime($time_now));

        // cek apakah ada request is_last
        if ($request->is_last == 'true') {
            $request->validate([
                'next_id' => 'required',
                'identitas_kuisioner_id' => 'required',
                'kuisioner_id' => 'required',
                'jawaban_id' => 'required',
            ]);

            RespondenKuisioner::create([
                'identitas_kuisioner_id' => $request->identitas_kuisioner_id,
                'kuisioner_id' => $request->kuisioner_id,
                'jawaban_id' => $request->jawaban_id,
                'created_at' => $time_now,
                'updated_at' => $time_now,
            ]);
            // jika ada maka update selesai kuisioner menjadi true
            $identitas_kuisioner = IdentitasKuisioner::find($request->user_id);
            $identitas_kuisioner->selesai_kuisioner = true;
            $identitas_kuisioner->save();

            return redirect()->route('home')->with('success', 'Kuisioner berhasil disimpan');
        } else {
            $request->validate([
                'next_id' => 'required',
                'identitas_kuisioner_id' => 'required',
                'kuisioner_id' => 'required',
                'jawaban_id' => 'required',
            ]);

            RespondenKuisioner::create([
                'identitas_kuisioner_id' => $request->identitas_kuisioner_id,
                'kuisioner_id' => $request->kuisioner_id,
                'jawaban_id' => $request->jawaban_id,
            ]);



            return redirect()->route('kuisioner', [$request->next_id, $request->identitas_kuisioner_id])->with('success', 'Kuisioner berhasil disimpan');
        }
    }
}
