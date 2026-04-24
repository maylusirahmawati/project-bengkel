<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Service;

class PendaftaranController extends Controller
{
     public function index()
    {
        $data = Pendaftaran::with('service')->get();
        return view('pendaftaran.index', compact('data'));
    }

    public function create()
    {
        $services = Service::all();
        return view('pendaftaran.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'nama' => 'required|min:3',
            'alamat' => 'required',
            'no_tlp' => 'required|numeric'
        ]);

        Pendaftaran::create($request->all());
        return redirect('/user/dashboard')->with('success', 'Data berhasil disimpan');
    }
}
