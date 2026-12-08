
@extends('layouts.app')

@section('title', 'Detail Gambar')

@section('content')

<h3>Detail Gambar</h3>

<div class="card" style="max-width: 600px;">
    <div class="card-body">

        <div class="mb-3">
            <strong>Nama Gambar:</strong>
            <p>{{ $image->name }}</p>
        </div>

        <div class="mb-3">
            <strong>Deskripsi:</strong>
            <p>{{ $image->description ?? '-' }}</p>
        </div>

        <div class="mb-3">
            <strong>Gambar:</strong>
            <br><br>

            <img src="{{ asset('storage/' . $image->image_path) }}"
                 class="img-fluid rounded"
                 style="max-width: 350px;">
        </div>

        <a href="{{ route('images.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('images.edit', $image) }}"
           class="btn btn-warning">
            Edit
        </a>

    </div>
</div>

@endsection
