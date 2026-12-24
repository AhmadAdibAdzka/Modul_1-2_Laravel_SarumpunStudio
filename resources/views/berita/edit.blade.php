@extends('layouts.admin')
@section('konten')
    <div class="container mt-5">
        <h2>Edit Berita</h2>
        <form action="{{ route('berita.update', $berita->slug) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="foto">Gambar</label>
                <input type="file" class="form-control" id="foto" name="foto" placeholder="Pilih gambar">
                @if($berita->foto)
                    <img src="{{ asset('storage/images/berita/' . $berita->foto) }}" alt="{{ $berita->judul_berita }}" class="img-thumbnail mt-2" width="200">
                @endif
            </div>
            <div class="mb-3">
                <label for="judul_berita">Judul Berita</label>
                <input type="text" class="form-control" id="judul_berita" name="judul_berita" value="{{ $berita->judul_berita }}" placeholder="Masukkan judul berita" required>
            </div>
            <div class="mb-3">
                <label for="isi">Isi Berita</label>
                <textarea class="form-control" id="isi" name="isi" rows="5" placeholder="Masukkan isi berita" required>{{ $berita->isi }}</textarea>
            </div>
            <div class="mb-3">
                <label for="author">Author</label>
                <input type="text" class="form-control" id="author" name="author" value="{{ $berita->author }}" placeholder="Masukkan nama author" required>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-primary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
@endsection
