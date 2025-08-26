<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'm_user';

    protected $primaryKey = 'p_user_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_name',
        'email',
        'password',
        'role',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static $rules = [
        'user_name' => [
            'required',
            'string',
            'min:3',
            'max:50',
            'regex:/^[a-zA-Z0-9_.-]+$/',
        ],
        'email' => [
            'required',
            'string',
            'email:rfc,dns',
            'max:100',
        ],
        'password' => [
            'required',
            'string',
            'min:8',
            'max:50',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
        ],
    ];
}
