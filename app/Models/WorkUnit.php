<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkUnit extends Model
{
    use HasFactory;

    protected $primaryKey = 'work_unit_id';
    protected $table = 'work_units';

    protected $fillable = ['name'];

    public function users()
    {
        return $this->hasMany(User::class, 'user_work_unit', "work_unit_id");
    }

    public function jobTitles()
    {
        return $this->hasMany(JobTitle::class, 'work_unit_id');
    }
}
