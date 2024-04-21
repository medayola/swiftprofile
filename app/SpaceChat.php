<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SpaceChat extends Model
{
    //Table Name
    protected $table = 'space_chats';

    //primary key
    public $primaryKey = 'id';

    //TImestamps
    public $timestamps = true;


    public function sender()
    {
        return $this->hasOne('App\User', 'id', 'sender_id');
    }
}