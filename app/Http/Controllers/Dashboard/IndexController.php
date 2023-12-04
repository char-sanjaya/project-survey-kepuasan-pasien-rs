<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Indek;
use App\Models\Kuisioner;
use App\Models\Feedback;
use App\Models\RespondenKuisioner;
use App\Models\IdentitasKuisioner;

class IndexController extends Controller
{
    public function index()
    {
        $indeks = Indek::all()->count();
        $kuisioner = Kuisioner::all()->count();
        $jawaban = RespondenKuisioner::all()->count();
        $identitas = IdentitasKuisioner::all()->count();
        return view('dashboard.index', compact('indeks', 'kuisioner', 'jawaban', 'identitas'));
    }
}
