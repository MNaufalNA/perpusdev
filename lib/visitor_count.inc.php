<?php

function get_ip_address(){
    foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key){
        if (array_key_exists($key, $_SERVER) === true){
            foreach (explode(',', $_SERVER[$key]) as $ip){
                $ip = trim($ip); // just to be safe

                if (filter_var($ip, FILTER_VALIDATE_IP) !== false){ // , FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
                    return $ip;
                }
            }
        }
    }
}

$visitor_web_table = 'visitor_web';
$hit_table = 'setneg_hit';

// visitor counter update
$ip = get_ip_address();
if(!is_null($ip)){
    $date = date('Y-m-d');
    $query = $dbs->query("SELECT * FROM `".$visitor_web_table."` WHERE ip = '".$ip."' AND access_date = '".$date."'");
    
    if(is_object($query)){
        if ($query->num_rows > 0) {
            // $vw = $query->fetch_assoc();
            $dbs->query("UPDATE `".$visitor_web_table."` SET `count` = `count` + 1 WHERE ip = '".$ip."' AND access_date = '".$date."'");
        }else{
            $dbs->query("INSERT `".$visitor_web_table."`(ip, count, access_date) VALUES ('".$ip."', 1, '".$date."')");
        }
    }else{
        $dbs->query("INSERT `".$visitor_web_table."`(ip, count, access_date) VALUES ('".$ip."', 1, '".$date."')");
    }
}

// hit counter update
$link = $dbs->query("SELECT * FROM `".$hit_table."` WHERE `hit_date` = CURDATE()");
$num_rows = $link->num_rows;
if (!$num_rows){
    // new day
    $link = $dbs->query("INSERT INTO `".$hit_table."` (`hit_date`, `hit`) VALUES (CURDATE(), 1)");
}else{
    // exist day, hit + 1
    $link = $dbs->query("UPDATE `".$hit_table."` SET `hit` = `hit` + 1 WHERE `hit_date` = CURDATE()");
}