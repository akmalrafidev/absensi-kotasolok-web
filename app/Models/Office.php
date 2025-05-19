<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;

    protected $primaryKey = "office_id";

    protected $fillable = [
        'office_name',
        'office_address',
        'office_lat',
        'office_long',
        'office_geofence_radius'
    ];

    public function orgUnits()
    {
        return $this->hasMany(OrgUnit::class, 'org_unit_id');
    }
}
