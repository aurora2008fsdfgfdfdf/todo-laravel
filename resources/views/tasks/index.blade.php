<!DOCTYPE html>
<html>
<head>
    <title>To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">

<div class="container">
    <h1 class="mb-4 text-center">To-Do List</h1>

    <form action="/tasks" method="POST" class="d-flex mb-4">
        @csrf
        {{-- resources/views/tasks/index.blade.php --}}

<form action="{{ route('tasks.store') }}" method="POST" class="d-flex mb-4">
    @csrf
    
    <input type="text" name="title" placeholder="Tambahkan tugas..." class="form-control me-2" required>
    
    {{-- Input Tanggal Baru --}}
    <input type="date" name="due_date" class="form-control me-2" title="Tanggal Jatuh Tempo">
    
    <button type="submit" class="btn btn-primary">Tambah</button>
</form>

{{-- Tambahkan error handling di sini jika ada error: --}}
@error('title')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
@error('due_date')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror
    <ul class="list-group">
        @foreach ($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <form action="/tasks/{{ $task->id }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <button style="border:none;background:none;" type="submit">
                            @if ($task->is_done)
                                ✔️
                            @else
                                ⭕
                            @endif
                        </button>
                    </form>

                    <span class="{{ $task->is_done ? 'text-decoration-line-through text-secondary' : '' }}">
                        {{ $task->title }}
                    </span>
                </div>
                {{-- resources/views/tasks/index.blade.php (di dalam loop @foreach) --}}

{{-- SISI KIRI: Ikon Status dan Teks Tugas --}}
<div class="d-flex align-items-center">
    {{-- ... kode form toggle status ... --}}
    
    <span class="ms-3 {{ $task->is_done ? 'text-decoration-line-through text-secondary' : '' }}">
        {{ $task->title }}
    </span>
    
    {{-- Tampilkan Tanggal Jatuh Tempo (jika ada) --}}
    @if ($task->due_date)
        <span class="ms-3 badge bg-warning text-dark">
            Batas: {{ \Carbon\Carbon::parse($task->due_date)->format('d M') }}
        </span>
    @endif
</div>

{{-- ... sisa kode untuk Tombol Edit dan Hapus ... --}}

                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
@foreach ($tasks as $task)

<div class="d-flex align-items-center">
    {{-- Form Update status is_done (Tetap ada untuk toggle cepat) --}}
    {{-- ... kode form PUT toggle status ... --}}
    
    <span class="ms-3 me-3 {{ $task->is_done ? 'text-decoration-line-through text-secondary' : '' }}">
        {{ $task->title }}
    </span>

    {{-- TOMBOL EDIT BARU --}}
    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-info text-white me-2">
        Edit
    </a>

    {{-- Form Delete --}}
    <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
    </form>
    @endforeach
</div>
</div>

</body>
</html>
