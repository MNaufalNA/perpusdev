<?php
	echo 'test';
	exit;
	function get_client_ip() {
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = 'HTTP_CLIENT_IP : '.getenv('HTTP_CLIENT_IP');
		else if(getenv('HTTP_X_FORWARDED_FOR'))
			$ipaddress = 'HTTP_X_FORWARDED_FOR : '.getenv('HTTP_X_FORWARDED_FOR');
		else if(getenv('HTTP_X_FORWARDED'))
			$ipaddress = 'HTTP_X_FORWARDED : '.getenv('HTTP_X_FORWARDED');
		else if(getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = 'HTTP_FORWARDED_FOR : '.getenv('HTTP_FORWARDED_FOR');
		else if(getenv('HTTP_FORWARDED'))
			$ipaddress = 'HTTP_FORWARDED : '.getenv('HTTP_FORWARDED');
		else if(getenv('REMOTE_ADDR'))
			$ipaddress = 'REMOTE_ADDR : '.getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
	}
	$ip = $_SERVER['REMOTE_ADDR'];
	var_dump($ip);
	var_dump(get_client_ip());
?>