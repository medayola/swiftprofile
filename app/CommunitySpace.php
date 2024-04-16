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
}