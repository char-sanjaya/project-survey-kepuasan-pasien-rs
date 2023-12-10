<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IdentitasKuisioner;
use App\Models\RespondenKuisioner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RespondenController extends Controller
{
    public function index()
    {
        // ambil semua data responden tanpa filter sudah selesai atau belum
        // $datas = IdentitasKuisioner::orderBy('created_at', 'desc')->get();

        // ambil semua data responden dengan filter sudah selesai
        $datas = IdentitasKuisioner::where('selesai_kuisioner', 'selesai')->orderBy('created_at', 'desc')->get();


        return view('dashboard.responden.index', compact('datas'));
    }

    public function detailResponden($id)
    {

        $respondens = RespondenKuisioner::where('identitas_kuisioner_id', $id)->get(['kuisioner_id', 'jawaban_id', 'created_at']);

        return view('dashboard.responden.detail', compact('respondens'));
    }
}
