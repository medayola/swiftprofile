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

}