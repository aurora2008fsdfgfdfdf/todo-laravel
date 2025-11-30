<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // app/Models/Task.php

protected $fillable = [
    'title',
    'is_done',
    'due_date', // Tambahkan ini
];
}
