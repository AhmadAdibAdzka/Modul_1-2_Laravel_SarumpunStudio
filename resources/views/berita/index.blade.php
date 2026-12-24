@extends('layouts.admin')
@section('konten')
    <div class="container mt-5">
        <a href="{{ route('berita.create') }}" class="btn btn-primary">Tambah Berita</a>
    </div>
    <div class="container mt-5">
        <div class="row">
            @foreach($berita as $item)
                <div class="col-md-4">
                    <div class="card">
                        <img src="{{ asset('storage/images/berita/' . $item->foto) }}" class="card-img-top" alt="{{ $item->judul_berita }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ Str::limit($item->judul_berita, 20) }}</h5>
                            <p>Dibuat oleh {{ $item->author }}</p>
                            <p class="card-text">{{ Str::limit($item->isi, 100) }}</p>
                            <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-primary">Lihat</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
