<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Add this import

class Meeting extends Model
{
    protected $fillable = ['title', 'date', 'place', 'topics', 'online_link', 'pdf_file', 'created_by'];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function employees()
    {
        return $this->belongsToMany(User::class, 'meeting_user');
    }
}