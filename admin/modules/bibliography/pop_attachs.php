<style type="text/css">
.form-style-2{
    max-width: 500px;
    padding: 20px 12px 10px 20px;
    font: 13px Arial, Helvetica, sans-serif;
}
.form-style-2-heading{
    font-weight: bold;
    font-style: italic;
    border-bottom: 2px solid #ddd;
    margin-bottom: 20px;
    font-size: 15px;
    padding-bottom: 3px;
}
.form-style-2 label{
    display: block;
    margin: 0px 0px 15px 0px;
}
.form-style-2 label > span{
    width: 100px;
    font-weight: bold;
    float: left;
    padding-top: 8px;
    padding-right: 5px;
}
.form-style-2 span.required{
    color:red;
}
.form-style-2 .tel-number-field{
    width: 60px;
    text-align: center;
}
.form-style-2 input.input-field{
    width: 48%;
   
}

.form-style-2 input.input-field,
.form-style-2 .tel-number-field,
.form-style-2 .textarea-field,
 .form-style-2 .select-field{
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    border: 1px solid #C2C2C2;
    box-shadow: 1px 1px 4px #EBEBEB;
    -moz-box-shadow: 1px 1px 4px #EBEBEB;
    -webkit-box-shadow: 1px 1px 4px #EBEBEB;
    border-radius: 3px;
    -webkit-border-radius: 3px;
    -moz-border-radius: 3px;
    padding: 7px;
    outline: none;
}
.form-style-2 .input-field:focus,
.form-style-2 .tel-number-field:focus,
.form-style-2 .textarea-field:focus,  
.form-style-2 .select-field:focus{
    border: 1px solid #0C0;
}
.form-style-2 .textarea-field{
    height:100px;
    width: 55%;
}
.form-style-2 input[type=submit],
.form-style-2 input[type=button]{
    border: none;
    padding: 8px 15px 8px 15px;
    background: #FF8500;
    color: #fff;
    box-shadow: 1px 1px 4px #DADADA;
    -moz-box-shadow: 1px 1px 4px #DADADA;
    -webkit-box-shadow: 1px 1px 4px #DADADA;
    border-radius: 3px;
    -webkit-border-radius: 3px;
    -moz-border-radius: 3px;
}
.form-style-2 input[type=submit]:hover,
.form-style-2 input[type=button]:hover{
    background: #EA7B00;
    color: #fff;
}
</style>
<script type="text/javascript">
function numbersonly(myfield, e, dec)
{
var key;
var keychar;

if (window.event)
key = window.event.keyCode;
else if (e)
key = e.which;
else
return true;
keychar = String.fromCharCode(key);

// control keys
if ((key==null) || (key==0) || (key==8) ||
(key==9) || (key==13) || (key==27) )
return true;

// numbers
else if ((("0123456789").indexOf(keychar) > -1))
return true;

// decimal point jump
else if (dec && (keychar == "."))
{
myfield.form.elements[dec].focus();
return false;
}
else
return false;
}	
</script>
<h3>Masukan Jumlah File yang akan di upload</h3>
<div class="form-style-2">

<form method='POST' action='#'>
<table width="100%"><tr>
<td width="100">
Jumlah file </td><td>:</td><td> 
<input type="number" max="100" class="tel-number-field" name="jumlah" value="1" maxlength="3" onKeyPress="return numbersonly(this, event)" alt="Inputkan Angka"/>

<?php
if (isset($_GET['biblioID']) AND $_GET['biblioID']) {
  $biblioID = (integer)$_GET['biblioID'];
}
error_reporting(0);
// isi jumlah maksimal file yang diupload

//echo "$biblioID";
?>
</td><td>
<input type='submit' name='send' value='pilih'/>
</td></tr></table>
</form>
<form method='POST' class="form" action='upload.php' enctype='multipart/form-data'>
<table width="100%"><tr>
<td width="100">
Akses </td><td>:</td><td>
<select name="akses" class="select-field">
<option value="public">Publik</option>	
<option value="private">Tertutup</option>	
</select>
</td><td>&nbsp;</td></tr>

</table>
<br/>
<b>File Upload</b><br/>


<?php
// jumlah file yang diupload
$jum = $_POST['jumlah'];

if(empty($jum)){
    // jika kosong
    echo"Silakan pilih jumlah file.";
}else{
    // jika isi lakukan looping input file
	$no=0;
    for($a=1;$a<=$jum;$a++){
	$no++;
        // input file sebanyak $a buah
        echo"<table><tr><td width='100'>
        File $no </td><td>: </td><td><input type='file' name='data$a' /></td><td>&nbsp;</td></tr>
        <input type='hidden' name='biblio' value='$biblioID' />
        <input type='hidden' name='jumlah[]' value='$a' /><br/>";
       echo"</table>";
    }
}
?>
<br/>
<input type='submit' name='upload' value='Upload'/>
</form>
</div>
