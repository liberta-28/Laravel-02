@extends('layouts.app') 

@section('title', 'Tambah ToDo Baru') 

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h1 class="card-title mb-0">Tambah ToDo Baru</h1>
                </div>
                <div class="card-body">
                    <a href="{{ route('todos.index') }}" class="btn btn-sm btn-secondary mb-3">
                        &larr; Kembali ke Daftar
                    </a>

                    <form action="{{ route('todos.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul:</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan:</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="selesai" name="selesai" value="1">
                            <label class="form-check-label" for="selesai">Sudah Selesai</label>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan ToDo</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection