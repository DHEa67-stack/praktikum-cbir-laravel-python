@extends('layouts.app')

@section('title', 'Daftar Gambar')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Gambar</h3>

    <div class="d-flex gap-2">

        {{-- Tombol Reindex --}}
        <form action="{{ route('images.reindex') }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin memproses ulang fitur gambar yang belum tersedia?')">

            @csrf

            <button type="submit" class="btn btn-success">
                Reindex Gambar
            </button>

        </form>

        {{-- Tombol Tambah Gambar --}}
        <a href="{{ route('images.create') }}"
           class="btn btn-primary">
            + Tambah Gambar
        </a>

    </div>
</div>

{{-- Notifikasi berhasil --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Notifikasi gagal --}}
@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- Notifikasi validasi --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<table class="table table-bordered table-striped bg-white align-middle">

    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Status Fitur</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($images as $image)

            @php
                $jumlahFitur = count($image->features ?? []);
            @endphp

            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    <img src="{{ asset('storage/' . $image->image_path) }}"
                         width="100"
                         class="rounded"
                         alt="{{ $image->name }}">
                </td>

                <td>{{ $image->name }}</td>

                <td>{{ $image->description }}</td>

                {{-- Status ekstraksi fitur --}}
                <td>
                    @if ($jumlahFitur === 512)

                        <span class="badge bg-success">
                            512 Fitur
                        </span>

                    @elseif ($jumlahFitur > 0)

                        <span class="badge bg-warning text-dark">
                            {{ $jumlahFitur }} Fitur
                        </span>

                    @else

                        <span class="badge bg-danger">
                            Belum tersedia
                        </span>

                    @endif
                </td>

                {{-- Tombol aksi CRUD --}}
                <td>
                    <a href="{{ route('images.show', $image) }}"
                       class="btn btn-info btn-sm">
                        Detail
                    </a>

                    <a href="{{ route('images.edit', $image) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('images.destroy', $image) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger btn-sm">
                            Hapus
                        </button>

                    </form>
                </td>
            </tr>

        @empty

            <tr>
                <td colspan="6" class="text-center">
                    Belum ada gambar.
                </td>
            </tr>

        @endforelse
    </tbody>

</table>

@endsection
