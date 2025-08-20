<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'location', 'user_id'];

    public function admin()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

