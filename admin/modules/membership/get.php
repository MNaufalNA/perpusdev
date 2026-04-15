<?php

define('INDEX_AUTH', '1');

sleep(1);
require '../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-membership');
require SB.'admin/default/session.inc.php';

	$id = $_POST['id'];
	$sql = $dbs->query("SELECT * FROM mst_member_type AS m LEFT JOIN status_member AS s ON m.member_periode=s.code WHERE member_type_id='$id'");
        $r= $sql->fetch_array();
		$type=floatval($r['type_id']);
		 
		if($r['type_id']=="Tidak Terbatas")
		{
			$kembali        = "2290-12-12";
		}
		else{
			$pinjam            = date("Y-m-d");
			$tujuh_hari        = mktime(0,0,0,date("n"),date("j"),date("Y")+$type);
			$kembali        = date("Y-m-d", $tujuh_hari);
		}
       


		
			echo $kembali;
			
		
		

?>
