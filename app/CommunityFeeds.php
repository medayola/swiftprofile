<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CommunityFeeds extends Model
{
    protected $table = 'community_feeds';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;


    public function creator()
    {
        return $this->hasOne('App\User', 'id', 'user_id');
    }

    public function comments()
    {
        return $this->hasMany('App\CommunityFeedComment', 'feed_id', 'id');
    }

}