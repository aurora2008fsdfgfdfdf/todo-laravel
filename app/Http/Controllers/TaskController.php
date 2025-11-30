<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::latest()->get();
        // $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks.index', compact('tasks'));
    }

    // app/Http/Controllers/TaskController.php

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|max:255',
        'due_date' => 'nullable|date', // Tambahkan validasi tanggal
    ]);

    // Tambahkan due_date ke data yang dibuat
    Task::create($request->only(['title', 'due_date']));

    return redirect('/');
}
    public function edit(Task $task)
    {
        // Mengirim objek $task yang akan diedit ke view edit.blade.php
        return view('tasks.edit', compact('task'));
    }
    
    public function update(Request $request, Task $task)
{
    // 1. Validasi input jika ada permintaan perubahan teks tugas
    if ($request->has('title')) {
        $request->validate([
            'title' => 'required|max:255',
        ]);
        $task->title = $request->title;
    }

    // 2. Logika untuk toggle status (jika tombol toggle yang diklik)
    if ($request->has('is_done')) {
        $task->is_done = $request->is_done == '1' ? true : false;
        // Atau lebih sederhana (jika menggunakan logika toggle dari update yang lama):
        // $task->is_done = !$task->is_done; 
    }
    
    // Perbaikan untuk fungsi toggle status:
    // Jika Anda hanya menggunakan tombol submit tanpa input 'title', gunakan logika toggle Anda yang lama:
    // $task->is_done = !$task->is_done;

    $task->save();

    // Redirect kembali ke halaman utama
    return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
}

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect('/');
    }
}
