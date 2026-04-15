 <?php
 error_reporting(0);
 date_default_timezone_set("Asia/Jakarta");
	$b = time();
	$hour = date("G",$b);
// direktori penyimpanan
$folder = "../../../repository/";

// ambil nilai yang dikirim
$jumlah = $_POST['jumlah'];
$akses = $_POST['akses'];
$biblioID = $_POST['biblio'];
// hitung jumlah array
$jum = count($jumlah);

if(!empty($jum)){
	//database configuration
	//$db = new mysqli('10.1.1.202','pengguna_perpustakaan','BSNdbperpustakaan2016','db_perpustakaan');
	require '../../../config.php';
    // lakukan looping untuk proses upload
    for($x=1;$x<=$jum;$x++){
   
        // nama File
        $namaFile = $_FILES['data'.$x]['name'];
       
        // tipe File
        $tipeFile = $_FILES['data'.$x]['tipe'];
       
        // ukuran file
        $ukuranFile = $_FILES['data'.$x]['size'];
       
        // tmp Name / path file sementara
        $pathFile = $_FILES['data'.$x]['tmp_name'];
       
        // upload file
        $uploadFile = $folder.$namaFile;
		$ext3 = substr($namaFile, strrpos($namaFile, '.') + 1);
		$title = basename($namaFile, substr(strrchr($namaFile, "."), 0));
		if($ext3=='pdf'){
			$ext3 = 'application/pdf';
		}elseif($ext3=='docx'){
			$ext3 = 'application/msword';
		}else{
			$ext3=$ext3;
		}
        // proses upload
            if($ukuranFile!=0){
                // lakukan upload move_uploaded_file(path file sementara, file tujuan upload)
                if(move_uploaded_file($pathFile,$uploadFile)){
                    //insert file information into db table
					$sql="INSERT INTO files (file_title, file_name, mime_type, uploader_id, input_date) VALUES('".$title."','".$namaFile."','".$ext3."','1','".date("Y-m-d H:i:s")."')";
					//die($sql);
					$db->query($sql);
						$data = "SELECT file_id FROM files WHERE input_date='".date("Y-m-d H:i:s")."'";
							//die($data);
							$data=$db->query($data);
								while($rows=$data->fetch_array()){
									//echo "$fileid";
									$sql_query="INSERT INTO biblio_attachment (biblio_id, file_id, access_type) VALUES('".$biblioID."','".$rows['file_id']."','".$akses."')";
									$db->query($sql_query);
								}
					//die($sql_query);
					
					echo "File : $namaFile Berhasil diupload <br/>";
					
                }else{
                    echo "File : $namaFile gagal diupload <br/>";
                }
            }else{
                echo "File gagal diupload <br/>";
            }
        }
} // jika $jum != 0
else{
    echo"Tidak ada file terpilih";
}
echo'<button type="reset" class="btn btn-default" onclick="history.go(-1);return false;">Back</button>';
?>