<h3>Masukan Jumlah File yang akan di upload</h3>
<form method='POST' action='#'>
Jumlah file : <select name='jumlah'>

<?php
if (isset($_GET['biblioID']) AND $_GET['biblioID']) {
  $biblioID = (integer)$_GET['biblioID'];
}
error_reporting(0);
// isi jumlah maksimal file yang diupload
$x = 25;

// lakukan looping untuk batas upload
for($i=1;$i<=$x;$i++){

    // menampilkan jumlah terpilih
    if(!empty($_POST['jumlah']) and $_POST['jumlah']==$i){
        echo"<option value='$i' selected>$i</option>";
    }else{
    // menampilkan keseluruhan
        echo"<option value='$i'>$i</option>";
    }
}
echo"</select>";
//echo "$biblioID";
?>
<input type='submit' name='send' value='pilih'/>
</form>

<form method='POST' action='upload.php' enctype='multipart/form-data'>
<table width="100%"><tr>
<td>
Judul </td><td>:</td><td>
<input type='text' name='judul' style="width: 90%;"/></td></tr>
<tr>
<td>
Url </td><td>:</td><td>
<input type='text' name='url' style="width: 80%;"/></td></tr>

<tr>
<td>
Deskripsi </td><td>:</td><td>
<textarea name="description" rows="3"  style="width: 80%;"></textarea></td></tr>

<tr>
<td>
Akses </td><td>:</td><td>
<select name="akses">
<option value="public">Publik</option>	
<option value="private">Tertutup</option>	
</select>

</td></tr>

</table>
<br/>

<?php

// jumlah file yang diupload
$jum = $_POST['jumlah'];

if(empty($jum)){
    // jika kosong
    echo"Silakan pilih jumlah file.";
}else{
    // jika isi lakukan looping input file
    for($a=1;$a<=$jum;$a++){
   
        // input file sebanyak $a buah
        echo"
        <input type='file' name='data$a' />
        <input type='hidden' name='biblio' value='$biblioID' />
        <input type='hidden' name='jumlah[]' value='$a' /><br/>";
       
    }
}
?>

<br/><input type='submit' name='upload' value='upload'/>
</form>

