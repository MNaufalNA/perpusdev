<!--
/**
 *
 * Copyright (C) 2016, @Smartsolution.co.id 
 * Author : Ridwan Arifin (ridwanosx@gmail.com)
 * Desember 2016
*/
-->

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>

<link rel="stylesheet" type="text/css" href="css/dropzone.css" />
<script type="text/javascript" src="js/dropzone.js"></script>
</head>
<body>
<?php
		if (isset($_GET['biblioID']) AND $_GET['biblioID']) {
			$biblioID = (integer)$_GET['biblioID'];
		}
		error_reporting(0);
		
			// isi jumlah maksimal file yang diupload
				
			//echo "$biblioID";
			?>
<h3>Masukan Jumlah File yang akan di upload</h3>
<div class="image_upload_div">
	<form action="uploads.php" class="dropzone">
		<?php echo"<input type='hidden' name='biblio' value='$biblioID' />";?>
    </form>
</div> 	
</body>
</html>


    

    
    
    
    
    

