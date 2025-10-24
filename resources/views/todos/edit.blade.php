@extends('layouts.app')

{{-- Variabel $todo diasumsikan dilempar dari controller --}}
@section('title', 'Edit ToDo: ' . $todo->judul) 

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h1 class="card-title mb-0">Edit ToDo: **{{ $todo->judul }}**</h1>
                </div>
                <div class="card-body">
                    <a href="{{ route('todos.index') }}" class="btn btn-sm btn-secondary mb-3">
                        &larr; Kembali ke Daftar
                    </a>

                    <form action="{{ route('todos.update', $todo->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul:</label>
                            {{-- Gunakan old() untuk menjaga input jika ada validasi error --}}
                            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $todo->judul) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan:</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $todo->keterangan) }}</textarea>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="selesai" name="selesai" value="1" {{ old('selesai', $todo->selesai) ? 'checked' : '' }}>
                            <label class="form-check-label" for="selesai">Sudah Selesai</label>
                        </div>

                        <button type="submit" class="btn btn-warning text-dark">Update ToDo</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection