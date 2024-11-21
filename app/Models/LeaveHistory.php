<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveHistory extends Model
{
    use HasFactory;

    protected $table = 'leave_histories';


    protected $primaryKey = 'leave_history_id';

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, "user_id", "user_id");
    }

}
