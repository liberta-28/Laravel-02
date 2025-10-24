@extends('layouts.app')

@section('title', 'Daftar ToDo')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h1 class="card-title mb-0 d-inline-block">Daftar ToDo</h1>
                    <a href="{{ route('todos.create') }}" class="btn btn-sm btn-success float-end">
                        + Tambah ToDo Baru
                    </a>
                </div>
                <div class="card-body">
                    {{-- Diasumsikan variabel $todos dilempar dari controller (e.g., Todo::all()) --}}
                    @if (isset($todos) && $todos->count() > 0)
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 5%;">#</th>
                                    <th scope="col" style="width: 25%;">Judul</th>
                                    <th scope="col" style="width: 30%;">Keterangan</th> 
                                    <th scope="col" style="width: 15%;">Status</th>
                                    <th scope="col" style="width: 25%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($todos as $todo)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $todo->judul }}</td>
                                        <td>{{ $todo->keterangan }}</td>
                                        <td>
                                            @if ($todo->selesai)
                                                <span class="badge text-bg-success">Selesai</span>
                                            @else
                                                <span class="badge text-bg-danger">Belum</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-sm btn-primary me-2">Edit</a>
                                            
                                            <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus ToDo ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-info text-center" role="alert">
                            🎉 Belum ada daftar ToDo. Silakan tambahkan tugas pertama Anda!
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection