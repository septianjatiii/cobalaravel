@extends('layouts.app')

@section('content')
<h4 class="mb-4">Input Harga Pangan</h4>

<form method="POST" action="/admin/harga" class="card p-4 shadow-sm">
    @csrf

    <div class="mb-3">
        <label>Komoditas</label>
        <select name="komoditas_id" class="form-select" required>
            @foreach($komoditas as $k)
                <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Pasar</label>
        <select name="pasar_id" class="form-select" required>
            @foreach($pasars as $p)
                <option value="{{ $p->id }}">{{ $p->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <button class="btn btn-success">Simpan</button>
</form>
@endsection
