<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CommunityFeedComment extends Model
{
    protected $table = 'community_feed_comments';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;


    public function comment_by()
    {
        return $this->hasOne('App\User', 'id', 'comment_by_id');
    }


    public function nestedcomments()
    {
        return $this->hasMany('App\CommunityFeedComment', 'comment_parent_id', 'id');
    }

}