<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkUnit extends Model
{
    use HasFactory;


    protected $fillable = ['name'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_work_unit');
    }
}
