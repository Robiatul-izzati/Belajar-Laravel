@extends('layouts.app')
@section('content')
<div class="container">
<h3>🛠️ Dashboard Admin Diskominfotik</h3>
<table class="table">
<tr><th>Tiket</th><th>Judul</th><th>Status</th><th>Aksi</th></tr>
@foreach($laporans as $l)
<tr>
<td>{{ $l->kode_tiket }}</td>
<td>{{ $l->judul }}</td>
<td>{{ $l->status }}</td>
<td>
<form method="POST" action="/admin/update/{{ $l->id }}">
@csrf
<select name="status" class="form-control">
<option>Menunggu</option>
<option>Diproses</option>
<option>Selesai</option>
</select>
<textarea name="catatan" class="form-control mt-1" placeholder="Catatan teknis"></textarea>
<button class="btn btn-success mt-1">Update</button>
</form>
</td>
</tr>
@endforeach
</table>
</div>
@endsection