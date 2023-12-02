<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bagian;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index');
    }

    public function kritikSaran()
    {
        $data_bagians = Bagian::all();
        return view('home.kritik-saran', compact('data_bagians'));
    }
}
