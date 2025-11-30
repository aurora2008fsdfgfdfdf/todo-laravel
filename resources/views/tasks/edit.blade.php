<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">Edit Tugas: {{ $task->title }}</h1>

        <form action="{{ route('tasks.update', $task) }}" method="POST" class="d-flex flex-column gap-3">
            @csrf
            @method('PUT') {{-- PENTING: Gunakan method PUT untuk update --}}

            <div class="form-group">
                <label for="title" class="form-label">Teks Tugas</label>
                <input type="text" name="title" id="title" class="form-control" 
                       value="{{ old('title', $task->title) }}" required>
                @error('title')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check">
                <input type="hidden" name="is_done" value="0"> {{-- Hidden field untuk memastikan 0 dikirim jika checkbox tidak dicentang --}}
                <input type="checkbox" name="is_done" id="is_done" class="form-check-input" value="1" 
                       @if ($task->is_done) checked @endif>
                <label for="is_done" class="form-check-label">Sudah Selesai?</label>
            </div>

            <button type="submit" class="btn btn-success mt-3">Simpan Perubahan</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>