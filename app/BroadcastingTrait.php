<?php

namespace App;

use App\Events\AstrologerStatusUpdated;
use App\Models\Astrologer\AstrologerDetails;

trait BroadcastingTrait
{
    //
    public function graph_update () {
        $online = AstrologerDetails::where(['active_status'=>'1'])->count();
        $busy = AstrologerDetails::where(['active_status'=>'1','session_status'=>'1'])->count();
        $data = ['online'=>$online,'busy'=>$busy];
        event(new AstrologerStatusUpdated($data));
    }
}
