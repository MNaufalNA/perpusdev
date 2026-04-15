<?php 
	/* Autocomplete */

	// key to authenticate
	define('INDEX_AUTH', '1');
	// key to get full database access
	define('DB_ACCESS', 'fa');

	if (!defined('SB')) {
	  // main system configuration
	  require '../../../sysconfig.inc.php';
	  // start the session
	  require SB.'admin/default/session.inc.php';
	}
	// IP based access limitation
	require LIB.'ip_based_access.inc.php';
	do_checkIP('smc');
	do_checkIP('smc-bibliography');

	require SB.'admin/default/session_check.inc.php';

	$return = array();
	$return['query'] = 'Unit';
	$return['suggestions'] = array();

	if($_GET['query'] != ''){
		$query = $_GET['query'];
		$data = $dbs->query("SELECT * FROM biblio WHERE LOWER(title) LIKE '%".$query."%' AND collection_type='0'");

		$i = 0;
		while ($d = $data->fetch_assoc()){
			$return['suggestions'][$i] = array('value' => $d['title'], 'data' => $d['biblio_id']);
			$i++;
		}
	}

	echo json_encode($return);