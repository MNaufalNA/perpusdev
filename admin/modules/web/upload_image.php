<?php
	define('INDEX_AUTH', '1');

	require '../../../sysconfig.inc.php';

	$folder   = 'inline';
	$filepath = IMGBS.'/'.$folder;

	$funcNum  = $_GET['CKEditorFuncNum'];

	$file = $_FILES['upload'];
	$name = rand().'-'.$file['name'];

	$message = '';

	if(move_uploaded_file($file['tmp_name'], $filepath.'/'.$name)){
		$url = SWB.IMG.'/'.$folder.'/'.$name;
		
		echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction(".$funcNum.", '".$url."', '".$message."');</script>";
	}else{
		$message = 'upload file failed, please try again!';
		// echo "<script type='text/javascript'>alert('upload file failed, please try again!');</script>";
		echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction(".$funcNum.", '', '".$message."');</script>";
	}
