<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'phone_no', 'country_name', 'account_status', 'verification_code', 'sent_number', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];


    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }


    public function jobber()
    {
        return $this->hasMany('App\Jobber', 'user_id', 'id');
    }

    public function alt_access()
    {
        return $this->hasMany('App\AltVideoAccess', 'b_a_a_user_id', 'id');
    }



    public function consulted()
    {
        return $this->hasMany('App\Consultation', 'user_id', 'id');
    }




    public function consult()
    {
        return $this->hasOne('App\Consultation', 'user_id');
    }




    public function order_no_cohort()
    {
        return $this->hasOne('App\OrderDetails', 'detail_user_id', 'id');
    }

    public function orders()
    {
        return $this->hasOne('App\Orders', 'order_user_id', 'id');
    }
}