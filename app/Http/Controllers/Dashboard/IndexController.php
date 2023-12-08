<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Indek;
use App\Models\Kuisioner;
use App\Models\Feedback;
use App\Models\RespondenKuisioner;
use App\Models\IdentitasKuisioner;
use App\Models\Jawaban;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index()
    {
        $day = date('d');
        $month = date('m');
        $year = date('Y');




        $sangat_memuaskan_id = DB::table('jawabans')->where('name', 'Sangat Memuaskan')->value('id');
        $memuaskan_id = DB::table('jawabans')->where('name', 'Memuaskan')->value('id');
        $kurang_memuaskan_id = DB::table('jawabans')->where('name', 'Cukup Memuaskan')->value('id');
        $tidak_memuaskan_id = DB::table('jawabans')->where('name', 'Tidak Memuaskan')->value('id');

        // cek bulan ini ada berapa hari
        $days_in_month = Carbon::now()->daysInMonth;


        // for ($i = $days_in_month; $i >= $day; $i--) {
        //     $sangat_memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $sangat_memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        //     $memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        //     $kurang_memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $kurang_memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        //     $tidak_memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $tidak_memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        //     $tanggal[$i] = $i;
        // }



        // // count data RespondenKuisioner where jawaban_id = sangat_memuaskan_id and created_at = today
        // $sangat_memuaskan = RespondenKuisioner::where('jawaban_id', $sangat_memuaskan_id)->whereDay('created_at', $day)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        // $memuaskan = RespondenKuisioner::where('jawaban_id', $memuaskan_id)->whereDay('created_at', $day)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        // $kurang_memuaskan = RespondenKuisioner::where('jawaban_id', $kurang_memuaskan_id)->whereDay('created_at', $day)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
        // $tidak_memuaskan = RespondenKuisioner::where('jawaban_id', $tidak_memuaskan_id)->whereDay('created_at', $day)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();


        for ($i = $day - 0; $i >= 1; $i--) {
            $sangat_memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $sangat_memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
            $memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
            $kurang_memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $kurang_memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
            $tidak_memuaskan[$i] = DB::table('responden_kuisioners')->where('jawaban_id', $tidak_memuaskan_id)->whereDay('created_at', $i)->whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
            $tanggal[$i] = $i;
        }















        // count data 
        $indeks = Indek::all()->count();
        $kuisioner = Kuisioner::all()->count();
        $jawaban = RespondenKuisioner::all()->count();
        $identitas = IdentitasKuisioner::all()->count();
        $feedback = Feedback::all()->count();
        $feedback_proses = Feedback::where('status_laporan', 'Proses')->count();
        $feedback_selesai = Feedback::where('status_laporan', 'Selesai')->count();
        return view('dashboard.index', compact('indeks', 'kuisioner', 'jawaban', 'identitas', 'feedback', 'feedback_proses', 'feedback_selesai', 'sangat_memuaskan', 'memuaskan', 'kurang_memuaskan', 'tidak_memuaskan', 'tanggal'));
    }
}
