@extends('layouts.admin')
@section('konten')
    <div class="container mt-5">
        <div class="card">
            <img src="{{ asset('storage/images/berita/' . $berita->foto) }}" class="card-img-top" alt="{{ $berita->judul_berita }}">
            <div class="card-body">
                <h5 class="card-title">{{ $berita->judul_berita }}</h5>
                <p class="card-text"><small class="text-muted">Author: {{ $berita->author }}</small></p>
                <p class="card-text">{{ $berita->isi }}</p>
                <a href="{{route('berita.edit', $berita->slug)}}" class="btn btn-primary">Edit</a>
                <form action="{{ route('berita.destroy', $berita->slug) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">Hapus</button>
                </form>
                <a href="{{ route('berita.index') }}" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>
@endsection
