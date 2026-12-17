@extends('layouts.app')

@section('title', 'To Do List')

@section('content')
    <h1 class="mb-4">To Do List</h1>

    @if (session('success'))
        <div class="alert theme-success d-flex align-items-center justify-content-between mb-4" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="card-title h5 mb-0">Tambah Tugas</h2>

            <form action="{{ route('tasks.store') }}" method="POST" class="d-flex flex-column gap-3" novalidate>
                @csrf

                <div class="form-field">
                    <label for="name" class="form-label">Nama Tugas</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        aria-describedby="name-error"
                    >
                    @error('name')
                        <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="form-control @error('description') is-invalid @enderror"
                        aria-describedby="description-error"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div id="description-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="btn-solid theme-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title h5 mb-0">Daftar Tugas</h2>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Tugas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <td><strong>{{ $task->name }}</strong></td>
                                <td>{{ $task->description }}</td>
                                <td>
                                    @if ($task->status === 'completed')
                                        <span class="badge rounded-pill theme-success">completed</span>
                                    @else
                                        <span class="badge rounded-pill theme-warning">pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn-outline btn-sm theme-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('tasks.delete', $task->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-outline btn-sm theme-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center fg-2 py-4">Belum ada tugas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="mb-0">To Do List</h1>

        <div class="d-flex align-items-center gap-3">
            <span class="fg-2">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-outline btn-sm theme-danger">Logout</button>
            </form>
        </div>
    </div>
@endsection