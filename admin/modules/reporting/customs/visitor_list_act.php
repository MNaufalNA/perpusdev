<?php
// key to authenticate
define('INDEX_AUTH', '1');

// main system configuration
require '../../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-reporting');
// start the session
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';
require SIMBIO.'simbio_DB/simbio_dbop.inc.php';
// privileges checking
$can_read = utility::havePrivilege('reporting', 'r');
$can_write = utility::havePrivilege('reporting', 'w');


if (!$can_read) {
    die('<div class="errorBox">'.__('You don\'t have enough privileges to access this area!').'</div>');
}

$sql_op = new simbio_dbop($dbs);
$data['isfinished'] = 1;
$update = $sql_op->update('visitor_count', $data, 'visitor_id='.$_POST['data']);
if($update){
    $j = 0;
    $visitor_q = $dbs->query('SELECT count(visitor_id) as jumlah FROM visitor_count WHERE isfinished = 0 AND checkin_date = (select checkin_date from visitor_count where visitor_id = '.$_POST['data'].')');
    if ($visitor_q->num_rows > 0) {
        $r = $visitor_q->fetch_assoc();
        $j = $r['jumlah'];
    }
    
    echo json_encode(['message' => 'Konsultasi selesai!', 'antrian' => 'Sisa antrian: '.$j.' antrian.']);
}