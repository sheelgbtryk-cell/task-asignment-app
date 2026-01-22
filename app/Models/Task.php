<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'assigned_to',
        'attachment',
    ];


    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
