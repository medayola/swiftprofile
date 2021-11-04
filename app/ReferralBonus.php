<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReferralBonus extends Model
{
               //Table Name
    protected $table = 'referral_bonus';

    //primary key
    public $primaryKey = 'referral_bonus_id';

    //TImestamps
    public $timestamps = true;
}
