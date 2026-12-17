@extends('layouts.app')

@section('title', 'Edit Tugas')
@section('container-width', '560px')

@section('content')
    <h1 class="mb-4">Edit Tugas</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="d-flex flex-column gap-3" novalidate>
                @csrf
                @method('PUT')

                <div class="form-field">
                    <label for="name" class="form-label">Nama Tugas</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $task->name) }}"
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
                    >{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div id="description-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="status" class="form-label">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="form-control @error('status') is-invalid @enderror"
                        aria-describedby="status-error"
                    >
                        <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>pending</option>
                        <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>completed</option>
                    </select>
                    @error('status')
                        <div id="status-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-solid theme-primary">Simpan</button>
                    <a href="{{ route('tasks.index') }}" class="btn-outline theme-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection