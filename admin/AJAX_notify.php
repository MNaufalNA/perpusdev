<?php

// key to authenticate
define('INDEX_AUTH', '1');

require_once '../sysconfig.inc.php';
// // session checking
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';

if(isset($_POST['type'])){
  if($_POST['type'] == 'reservation'){
    // get reservation
    $sql_string = "select member_name, reserve.member_id, title, item.item_code from reserve 
    join member on member.member_id = reserve.member_id
    join item on reserve.item_code = item.item_code
    join biblio on item.biblio_id = biblio.biblio_id
    where reserve_date >= '".date('Y-m-d H:i:s', $dbs->escape_string(trim($_POST['time'])))."' limit 1";

    // send query to database
    $query = $dbs->query($sql_string);
    $error = $dbs->error;
    if ($error) {
      die('SQL ERROR : '.$error);
    }

    if ($query->num_rows > 0) {
      $r = $query->fetch_assoc();
      echo $r['member_name'] . ' (' . $r['member_id']. ') ' . 'melakukan pemesanan koleksi ' . substr($r['title'], 0, 40) . '... (item code '.$r['item_code'].')';
    }
  }elseif($_POST['type'] == 'consultation'){
    // get konsultasi
    $sql_string = "select * from visitor_count where need like '%konsultasi%' and checkin_date = '".date('Y-m-d', $dbs->escape_string(trim($_POST['time'])))."' and checkin_time >= '".date('H:i:s', $dbs->escape_string(trim($_POST['time'])))."' order by visitor_id desc limit 1";

    // send query to database
    $query = $dbs->query($sql_string);
    $error = $dbs->error;
    if ($error) {
      die('SQL ERROR : '.$error);
    }

    if ($query->num_rows > 0) {
      $r = $query->fetch_assoc();
      echo $r['member_name'] . ' ingin melakukan konsultasi.';
    }
  }
}
