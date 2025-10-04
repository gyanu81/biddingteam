<?php

//namespace App\Helper;


use App\Agency;
use App\Capture;
use App\Claim;
use App\Models\Permission;
use App\Service;

if (! function_exists('get_image')) {
    function get_image($img,$class) {
       return "<img src='$img' class='align $class'>";
    }
}
if (! function_exists('get_total_count')) {
    function get_total_count($modal) {
        return $modal::count();
    }
}
if (! function_exists('get_field_total')) {
    function get_field_total($modal,$field,$condition) {

            $data=$modal::where($condition[0],$condition[1])->get();
        foreach ($data as $order_items)
        {
            $order_items->rate = $order_items->getItems();
        }
        //return $items->sum('price');
        return $data;

    }
}
if (! function_exists('get_permission_name')) {
    function get_permission_name($key)
    {
        $name=Permission::where("key",$key)->first();
        return $name->name??"";
    }
}
if (! function_exists('get_validation_error')) {
    function get_validation_error($array)
    {
        $string='';
        foreach ($array as $k=>$mess_)
        {
            foreach($mess_ as $k_=>$mess__)
            {
                $string .= $mess__;
            }
        }
        return $string??"";
    }
}
if (! function_exists('getModelI')) {
    function getModelI($model,$id)
    {
        $modelinstance=$model::where('id',$id)->first();
        return $modelinstance;
    }
}
if (! function_exists('getformatted_date')) {
    function getformatted_date($dt)
    {
        $date=$dt;
        /*$ex=explode('-',$dt);
        if(sizeof($ex)>1){
            $date=date("Y-m-d",strtotime($ex[2].'-'.$ex[1].'-'.$ex[0]));
        }*/
        return $date;
    }

}
if (! function_exists('getpermissions')) {
    function getpermissions()
    {
        $permissions=['Dashboard','User','Role','Tender','Accountant','Invoice','Report','Categories','Master'];
        return $permissions;
    }
}
if (! function_exists('getIPAddress')) {
    function getIPAddress()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } //whether ip is from the proxy
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ip = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_X_CLUSTER_CLIENT_IP']))
            $ip = $_SERVER['HTTP_X_CLUSTER_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ip = $_SERVER['HTTP_FORWARDED'];
        else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }
}
if (! function_exists('insert_notification')) {
    function insert_notification($title,$message, $userid)
    {
        \App\Notification::create([
            "user_id"=>$userid,
            "title"=>$title,
            "message"=>$message

        ]);
    }
}
if (! function_exists('getSponser')) {
    function getSponser($code){
        return $user=\App\Models\User::where('referral_code',$code)->first()??[];
    }
}
