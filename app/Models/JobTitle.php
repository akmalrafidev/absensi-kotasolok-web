<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTitle extends Model
{
    use HasFactory;

    protected $primaryKey = 'job_title_id';
    protected $table = 'job_titles';

    protected $fillable = [
        'work_unit_id',
        'job_title_role',
        'job_title_name',
        'job_title_level',
    ];

    public function workUnit()
    {
        return $this->belongsTo(WorkUnit::class, 'work_unit_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'job_title_id');
    }
}
