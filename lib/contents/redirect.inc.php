<?php
	$url = SWB;

	if($_GET['to'] == 'book' || $_GET['to'] == 'repobuku' || $_GET['to'] == 'repomajalah' || $_GET['to'] == 'repobsnweekly' || $_GET['to'] == 'repoprosiding' || $_GET['to'] == 'repolaporankinerja' || $_GET['to'] == 'repolaporanpenelitian' || $_GET['to'] == 'reposkripsi' || $_GET['to'] == 'repopublikasilain'){
		$data = $_GET;
		$to = $_GET['to'];

		unset($data['to']);
		unset($data['p']);

		foreach ($data as $index => $value) {
			if($value == ''){
				unset($data[$index]);
			}
		}

		$url .= 'index.php?p='.$to;
		$url .= '&keywords='.urlencode(http_build_query($data));
		// $url .= '&collection_type=0';
	}

	// Redirect browser 
	header("Location: ".$url);
	  
	exit; 
?>