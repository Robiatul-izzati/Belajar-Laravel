<?php
namespace App\Http\Controllers;


use App\Models\Laporan;
use Illuminate\Http\Request;


class AdminController extends Controller
{
public function index()
{
$laporans = Laporan::all();
return view('admin.dashboard', compact('laporans'));
}


public function update(Request $request, $id)
{
Laporan::find($id)->update([
'status' => $request->status,
'catatan_teknis' => $request->catatan
]);


return back();
}
}