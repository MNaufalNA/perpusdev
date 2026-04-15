<?php
define('INDEX_AUTH', '1');

require 'sysconfig.inc.php';
require SIMBIO.'simbio_UTILS/simbio_date.inc.php';
require MDLBS.'membership/member_base_lib.inc.php';
require LIB.'phpmailer/PHPMailerAutoload.php';

// get data
$memberID = $dbs->escape_string(trim('199102042014021002'));
// create member Instance
$member = new member($dbs, $memberID);
$member->member_email = 'haniefhan@gmail.com';

// send e-mail
$status = $member->sendOverdueNotice();
var_dump($status);
?>