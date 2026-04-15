<?php
// key to authenticate
if (!defined('INDEX_AUTH')) {
    define('INDEX_AUTH', '1');
}

// rest for a while
sleep(1);
require '../../sysconfig.inc.php';

header('Content-type: text/javascript');

$json_array = array();
$json_array['status'] = 0;
$json_array['data'] = array();
$json_array['msg'] = '';

if($_GET['emailhp'] != ''){
    $emailhp = $_GET['emailhp'];
    $data_q = $dbs->query("SELECT * FROM visitor_count WHERE user_phone = '".$emailhp."' OR user_email = '".$emailhp."' LIMIT 1");
    if ($data_q->num_rows >= 1) {
        $json_array['status'] = 1;
        while ($data_d = $data_q->fetch_assoc()) {
            $json_array['data'] = $data_d;
        }
    }else{
        $json_array['msg'] = 'Email / Nomor Telepon belum terdaftar!';
    }
}else{
    $json_array['msg'] = 'Email / Nomor Telepon harus diisi!';
}

echo json_encode($json_array);