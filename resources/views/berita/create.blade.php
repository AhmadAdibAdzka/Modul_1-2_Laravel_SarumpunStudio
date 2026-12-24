@extends('layouts.admin')
@section('konten')
    <div class="container mt-5">
        <h2>Tambah Berita</h2>
        <form action="{{route('berita.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="foto">Gambar</label>
                <input type="file" class="form-control" id="foto" name="foto" placeholder="Pilih gambar">
            </div>
            <div class="mb-3">
                <label for="judul_berita">Judul Berita</label>
                <input type="text" class="form-control" id="judul_berita" name="judul_berita" placeholder="Masukkan judul berita" required>
            </div>
            <div class="mb-3">
                <label for="isi">Isi Berita</label>
                <textarea class="form-control" id="isi" name="isi" rows="5" placeholder="Masukkan isi berita" required></textarea>
            </div>
            <div class="mb-3">
                <label for="author">Author</label>
                <input type="text" class="form-control" id="author" name="author" placeholder="Masukkan nama author" required>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-primary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
