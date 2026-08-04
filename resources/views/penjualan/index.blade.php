@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')

@include('layouts.navbar')

@if (session('errors'))
<<<<<<< HEAD
<div class="alert alert-danger">
    {{ session('errors') }}
</div>
=======
          <div class="alert alert-danger">
            {{ session('errors') }}
          </div>
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
@endif

<h1>Halaman Penjualan</h1>

<<<<<<< HEAD
<a href="{{ route('admin.penjualan.create') }}" class="btn btn-primary mb-3">
    Create
</a>

<form action="{{ route('admin.penjualan.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input
=======
<a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">Create</a>

<form action="{{ route('penjualan.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input 
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
            type="text"
            name="search"
            value="{{ request()->search }}"
            class="form-control"
<<<<<<< HEAD
            placeholder="Search penjualan">
        <button class="btn btn-outline-secondary" type="submit">
            Search
        </button>
=======
            placeholder="Search penjualan"
            >
            <button class="btn btn-outline-secondary" type="submit">
                Search
            </button>
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
    </div>
</form>

<table class="table">
<<<<<<< HEAD
    <thead>
        <tr>
            <th>#</th>
            <th>Tanggal Transaksi</th>
            <th>Kasir</th>
            <th>Total Pembayaran</th>
            <th>Metode Pembayaran</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($sales as $sale)
        <tr>
            <td>{{ $sales->firstItem() + $loop->index }}</td>
            <td>{{ $sale->created_at->translatedFormat('d-m-Y H:i:s') }}</td>
            <td>{{ $sale->user->name }}</td>
            <td>Rp {{ number_format($sale->total_pembayaran) }}</td>
            <td>{{ $sale->metode_pembayaran }}</td>
            <td>{{ $sale->status }}</td>
            <td>
                <a href="" class="btn btn-primary btn-sm">Detail</a>

                @can('view', $sale)
                <a href="{{ route('admin.penjualan.edit', $sale) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>
                @endcan

                @can('delete', $sale)
                <form action="{{ route('admin.penjualan.destroy', $sale) }}"
                    method="POST"
                    class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Apakah anda yakin akan menghapus penjualan ini?')">
                        Hapus
                    </button>
                </form>
                @endcan
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">
                Data Tidak Ditemukan
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $sales->links() }}

=======
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Tanggal Transaksi</th>
      <th scope="col">Kasir</th>
      <th scope="col">Total Pembayaran</th>
      <th scope="col">Metode Pembayaran</th>
      <th scope="col">Status</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($sales as $sale)
    <tr>
      <th scope="row">{{ $sales->firstItem() + $loop->index }}</th>
      <td>{{ $sale->created_at->translatedFormat('d-m-Y H:i:s') }}</td>
      <td>{{ $sale->user->name }}</td>
      <td>Rp.{{ number_format($sale->total_pembayaran) }}</td>
      <td>{{ $sale->metode_pembayaran }}</td>
      <td>{{ $sale->status }}</td>
      <td class="d-flex gap-1">
        <a href="" class="btn btn-primary">Detail</a>
        @can('view', $sale)
        ||
        <a href="{{ route('penjualan.edit', $sale) }}" class="btn btn-warning">Edit</a>
        @endcan
        @can('delete', $sale)
        ||
        <form action="{{ route('penjualan.destroy', $sale) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Apakah anda yakin akan menghapus penjualan ini?')">
                Hapus
            </button>
        </form>
        @endcan
      </td>
    </tr>
    @empty
    <tr>
        <td colspan="6">Data Tidak Ditemukan</td>
    </tr>
    @endforelse
  </tbody>
</table>
{{ $sales->links() }}
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
@endsection