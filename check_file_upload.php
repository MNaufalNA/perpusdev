<?php
	$sysconf = array();
	// $upload_max_filesize = intval(ini_get('upload_max_filesize'))*1024;
	// $post_max_size = intval(ini_get('post_max_size'))*1024;
	$upload_max_filesize = ini_get('upload_max_filesize');
	$post_max_size = ini_get('post_max_size');

	echo '// setting di php.ini<br/>';
	// echo 'upload_max_filesize = '.$upload_max_filesize.' KB = '.($upload_max_filesize / 1024).' MB<br/>';
	// echo 'post_max_size = '.$post_max_size.' KB = '.($post_max_size / 1024).' MB<br/>';
	echo 'upload_max_filesize = '.$upload_max_filesize.'<br/>';
	echo 'post_max_size = '.$post_max_size.'<br/>';
?>