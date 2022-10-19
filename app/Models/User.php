<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Hash;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    const ROLE_SUPER_ADMIN = 'super-admin';

    const ROLE_APP_USER = 'app-user';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'birthdate',
        'mobile',
        'email',
        'password',
        'age',
        'ndis_number'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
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

    /**
     * Hash passwords on set.
     *
     * @param $value
     */
    public function setPasswordAttribute($value)
    {
        if (trim($value) != '') {
            $this->attributes['password'] = Hash::make(trim($value));
        }
    }

    public function preference()
    {
        return $this->belongsTo(UserPreference::class, 'id', 'user_id');
    }

    public function userInterest()
    {
        return $this->hasMany(UserInterest::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
