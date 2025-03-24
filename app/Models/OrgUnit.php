<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrgUnit extends Model
{
    use HasFactory;

    protected $primaryKey = 'org_unit_id';

    protected $fillable = ['parent_id', 'office_id', 'org_unit_name', 'is_head_role', 'role_level'];

    public function parent()
    {
        return $this->belongsTo(OrgUnit::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(OrgUnit::class, 'parent_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
