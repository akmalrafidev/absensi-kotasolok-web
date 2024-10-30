<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

     protected static function boot()
     {
         parent::boot();
 
         // Assign a UUID when a new user is created
         static::creating(function ($user) {
             if (empty($user->user_id)) {
                 $user->user_id = (string) Str::uuid();
             }
         });
     }

    protected $fillable = [
        'user_nip',
        'user_password',
        'user_first_name',
        'user_last_name',
        'user_email',
        'user_phone_number',
        'user_job_title',
        'user_work_unit',
        'user_work_period',
        'user_photo_url',
        'user_role',
        'user_is_on_leave',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'user_password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
