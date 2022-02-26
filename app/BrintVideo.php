<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BrintVideo extends Model
{
        //Table Name
    protected $table = 'brint_videos';

    //primary key
    public $primaryKey = 'brint_video_id';

    //TImestamps
    public $timestamps = true;



     public function views()
    {
        return $this->hasMany('App\VideoView', 'video_id' ,'brint_video_id');
    }

     public function all_orders()
    {
        return $this->hasMany('App\OrderDetails', 'detail_p_id' ,'b_v_p_id');
    }


 public function all_access()
    {
        return $this->hasMany('App\AltVideoAccess', 'b_a_a_b_v_id' ,'brint_video_id');
    }



}
