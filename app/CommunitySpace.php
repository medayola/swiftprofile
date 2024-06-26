<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CommunitySpace extends Model
{
    protected $table = 'community_space';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;

    public function members()
    {
        return $this->hasMany('App\SpaceMember', 'space_id', 'id');
    }


    public function membershipType()
    {
        return $this->hasOne('App\SpaceMember', 'space_id', 'id');
    }


    // public function pre_assign()
    // {
    //     return $this->hasOne('App\presentationAssign', 'admin_id', 'id');
    // }


}