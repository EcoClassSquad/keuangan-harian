<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'users';

    protected $fillable = [
        'user_nama',
        'user_alamat',
        'user_username',
        'user_email',
        'user_notlp',
        'user_password',
        'user_level',
    ];

    protected $hidden = [
        'user_password',
    ];

    public function setUserPasswordAttribute($value)
    {
        $this->attributes['user_password'] = bcrypt($value);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->user_id)) {
                $model->user_id = Str::random(16);
            }
            if (empty($model->user_level)) {
                $model->user_level = 'siswa'; // default saat register biasa
            }
        });
    }

    protected static function readUser()
    {
        $data = self::all();
        return $data;
    }
    protected static function readUserById($id)
    {
        $User = self::find($id);
        return $User;
    }

    protected static function updateUser($id, $data)
    {
        $User = self::find($id);
        if ($User) {
            $User->update($data);
            return $User;
        }
        return null;
    }
}
