@extends('layouts.app')

@section('content')
<h4 class="mb-4">Tabel Harga Pangan</h4>
<a href="{{ url('/export-excel') }}" class="btn btn-success mb-3">
    Export Excel
</a>

<form method="GET" class="row g-2 mb-4 align-items-end">
    <div class="col-md-3">
        <label>Komoditas</label>
        <select name="komoditas" class="form-select">
            <option value="">Semua</option>
            @foreach($komoditas as $k)
                <option value="{{ $k->id }}" {{ request('komoditas')==$k->id?'selected':'' }}>
                    {{ $k->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label>Pasar</label>
        <select name="pasar" class="form-select">
            <option value="">Semua</option>
            @foreach($pasars as $p)
                <option value="{{ $p->id }}" {{ request('pasar')==$p->id?'selected':'' }}>
                    {{ $p->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label>Dari</label>
        <input type="date" name="start" class="form-control" value="{{ request('start') }}">
    </div>

    <div class="col-md-2">
        <label>Sampai</label>
        <input type="date" name="end" class="form-control" value="{{ request('end') }}">
    </div>

    <div class="col-md-2">
        <button class="btn btn-success w-100">Filter</button>
    </div>
</form>


<table class="table table-bordered table-striped">
    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Komoditas</th>
            <th>Pasar</th>
            <th>Tanggal</th>
            <th>Harga</th>
        </tr>
    </thead>
    <tbody>
        @forelse($hargas as $h)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $h->komoditas->nama }}</td>
            <td>{{ $h->pasar->nama }}</td>
            <td>{{ $h->tanggal }}</td>
            <td>Rp {{ number_format($h->harga) }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Data tidak tersedia</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
