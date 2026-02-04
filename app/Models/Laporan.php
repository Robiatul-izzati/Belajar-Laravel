<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Laporan extends Model
{
use HasFactory;


protected $fillable = [
'kode_tiket','user_id','judul','deskripsi','kategori','status','catatan_teknis'
];
}