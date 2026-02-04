<?php
namespace App\Http\Controllers;


use App\Models\Laporan;
use Illuminate\Http\Request;


class LaporanController extends Controller{
    public function index(){
        $laporans = Laporan::where('user_id', auth()->id())->get();
        return view('dashboard', compact('laporans'));

    }


    public function store(Request $request)
    {
        $request->validate([
        'judul' => 'required',
        'deskripsi' => 'required',
        'kategori' => 'required'
        ]);


        Laporan::create([
        'kode_tiket' => 'TIK-' . time(),
        'user_id' => auth()->id(),
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'kategori' => $request->kategori,
        ]);


    return back()->with('success','Laporan berhasil dikirim');
    }
}