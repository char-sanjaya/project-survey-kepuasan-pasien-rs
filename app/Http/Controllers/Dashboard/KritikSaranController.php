<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;

class KritikSaranController extends Controller
{
    public function indexAdmin()
    {
        $datas = Feedback::orderBy('created_at', 'desc')->get();
        return view('dashboard.kritik-saran.admin', compact('datas'));
    }

    public function indexMaster()
    {
        if (Auth::user()->role != 'superadmin') {
            return redirect()->route('dashboard');
        } else {
            $datas = Feedback::orderBy('created_at', 'desc')->get();

            return view('dashboard.kritik-saran.master', compact('datas'));
        }
    }

    public function detailKritikSaranMaster(Feedback $kritikSaran)
    {
        if (Auth::user()->role != 'superadmin') {
            return redirect()->route('dashboard');
        } else {

            return view('dashboard.kritik-saran.detail-master', compact('kritikSaran'));
        }
    }

    public function storeStatus(Feedback $kritikSaran)
    {
        if (Auth::user()->role != 'superadmin') {
            return redirect()->route('dashboard');
        } else {
            // find data by id
            $data = Feedback::findOrFail($kritikSaran->id);

            // update data
            $data->status_laporan = request('status_laporan');

            // save data
            $data->save();



            return redirect()->route('dashboard.kritik-saran.detail.master');
        }
        return view('dashboard.kritik-saran.detail-master', compact('kritikSaran'));
    }
}
