<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    use HasFactory;

    protected $table = 'qr_codes';

    protected $fillable = [
        'qr_code_session_unique_code',
        'qr_code_valid_by',
        'qr_code_valid_until',
        'qr_code_valid_check',
    ];
}
