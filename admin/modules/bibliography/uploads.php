<?php
if(!empty($_FILES)){
	require '../../../config.php';
	date_default_timezone_set("Asia/Jakarta");
	$b = time();
	$hour = date("G",$b);
	$akses = 'public';
	$biblioID = $_POST['biblio'];
		$sql = "SELECT * FROM biblio WHERE biblio_id='$biblioID'";
			$result = $db->query($sql);
				$rows = $result->fetch_assoc();
					$title = $rows['title'];;
					//die($title);
	mkdir("../../../repository/$biblioID",0777);	
	$targetDir = "../../../repository/$biblioID/";	
	$fileName = $_FILES['file']['name'];
	$targetFile = $targetDir.$fileName;
	$title = basename($fileName, substr(strrchr($fileName, "."), 0));
	$type = 'application/pdf';
	if(move_uploaded_file($_FILES['file']['tmp_name'],$targetFile)){		
		//insert file information into db table
		$proses="INSERT INTO files (file_title, file_name,  mime_type, uploader_id, input_date) VALUES('".$title."','".$fileName."','".$type."','1','".date("Y-m-d H:i:s")."')";
		  //die($proses);
		   $simpan=$db->query($proses);
			$data = "SELECT file_id FROM files WHERE input_date='".date("Y-m-d H:i:s")."'";
							//die($data);
							$data=$db->query($data);
								while($rows=$data->fetch_assoc()){
									$file_id = $rows['file_id'];
									//echo "$file_id";
									$sql_query="INSERT INTO biblio_attachment (biblio_id, file_id, access_type) VALUES('".$biblioID."','".$rows['file_id']."','".$akses."')";
									$db->query($sql_query);
								}
	}
	
}
?>