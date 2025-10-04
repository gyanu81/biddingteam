<?php


namespace App\Helper;
use Illuminate\Http\Request;
use App\Models\LogActivity as LogActivityModel;

class LogActivity
{
    public static function addToLog($subject,$type='--',$ip='')
    {
        $log = [];
        $log['user_id'] = auth()->check() ? auth()->user()->id : 1;
        $log['user_name'] = auth()->check() ? auth()->user()->name : '--';
        $log['activity'] = $subject;
        $log['type'] = $type;
        $log['ip'] = getIPAddress();
        LogActivityModel::create($log);
    }
    public static function logActivityLists()
    {
        return LogActivityModel::latest()->get();
    }
}
