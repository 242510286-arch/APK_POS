@extends('layouts.app')

@section('title', 'Produk')

@section('content')

@include('layouts.navbar')

<h1>Halaman Produk</h1>

@can('create', App\Models\Produk::class)
<<<<<<< HEAD
<a href="{{ route('admin.produk.create') }}" class="btn btn-primary mb-3">
    Create
</a>
@endcan

<form action="{{ route('admin.produk.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            value="{{ request()->search }}"
            class="form-control"
            placeholder="Search nama produk">
        <button class="btn btn-outline-secondary" type="submit">
            Search
=======
<a href="{{ route('produk.create') }}" method="GET" class="btn btn-primary mb-3">create</a>
@endcan

<form action="{{ route('produk.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input 
            type="text"
            name="search"
            value=""
            class="form-control"
            placeholder="Search nama produk"
        >
        <button class="btn btn-outline-secondary" type="submit">
          Search
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
        </button>
    </div>
</form>

<table class="table">
<<<<<<< HEAD
    <thead>
        <tr>
            <th>#</th>
            <th>User</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
        <tr>
            <td>{{ $products->firstItem() + $loop->index }}</td>
            <td>{{ $product->user->name }}</td>

            <td>
                <img src="{{ asset('storage/' . $product->foto) }}"
                     width="100"
                     class="img-thumbnail">
            </td>

            <td>{{ $product->nama }}</td>
            <td>Rp {{ number_format($product->harga_beli) }}</td>
            <td>Rp {{ number_format($product->harga_jual) }}</td>
            <td>{{ $product->stok }}</td>

            <td>
                @can('update', $product)
                <a href="{{ route('admin.produk.edit', $product) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>
                @endcan

                @can('delete', $product)
                <form action="{{ route('admin.produk.destroy', $product) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Apakah anda yakin akan menghapus produk ini?')">
                        Hapus
                    </button>
                </form>
                @endcan
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">
                Data tidak tersedia.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

=======
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">User</th>
      <th scope="col">Foto</th>
      <th scope="col">Nama</th>
      <th scope="col">Harga Beli</th>
      <th scope="col">Harga Jual</th>
      <th scope="col">Stok</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($products as $product)
    <tr>
      <th scope="row">{{ $products->firstItem() + $loop->index }}</th>
      <td>{{ $product->user->name }}</td>
      <td>
        <img src="{{ asset('storage/' . $product->foto) }}"
            width="100"
            class="img-thumbnail">
      </td>
      <td>{{ $product->foto }}</td>
      <td>{{ $product->nama }}</td>
      <td>{{ $product->harga_beli }}</td>
      <td>{{ $product->harga_jual }}</td>
      <td>{{ $product->stok }}
      <td class="d-flex gap-1">
        @can('update', $product)
        <a href="{{ route('produk.edit', $product) }}" class="btn btn-warning">Edit</a>
        @endcan
        ||
        @can('delete', $product)
        <form action="{{ route('produk.destroy', $product) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Apakah anda yakin akan menghapus user ini?')">
                Hapus
            </button>
            </form>
        @endcan
      </td>
    </tr>
    <tr>
        @empty
        <tr>
            <td colspan=8><h1>Data tidak tersedia.</h1></td>
        </tr>
        @endforelse
  </tbody>
</table>
>>>>>>> 5416f579df75a9e2876c6b243c75f303f353fc36
{{ $products->links() }}

@endsection