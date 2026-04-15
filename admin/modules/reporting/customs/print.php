<?php
/**
 *
 * Created by
 * @Name    : Oky Desi Aneka
 * @Company : Isatech Indonesia
 * @Email   : support@isatechindonesia.com 
 *
 * Copyright (C) 2010  Arie Nugraha (dicarve@yahoo.com)
 * Modified for Excel output (C) 2010 by Wardiyono (wynerst@gmail.com)
 * 
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 */

// key to authenticate
define('INDEX_AUTH', '1');

// main system configuration
require '../../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-reporting');
// start the session
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';
// privileges checking
$can_read = utility::havePrivilege('reporting', 'r');
$can_write = utility::havePrivilege('reporting', 'w');

if (!$can_read) {
    die('<div class="errorBox">'.__('You don\'t have enough privileges to access this area!').'</div>');
}
if (isset($_GET['vid'])) {
	$vid = $_GET['vid'];
	$data = $dbs->query('SELECT vc.antrean AS \''.__('No Antrean').'\','.
        'vc.checkin_date AS \''.__('Tanggal Konsultasi').'\','.
        'vc.member_name AS \''.__('Visitor Name').'\','.
        'if(vc.gender = 1,\'Laki-laki\',\'Perempuan\') AS \''.__('Gender').'\','.
        'vc.institution AS \''.__('Institution').'\','.
        'vc.user_address AS \''.__('Alamat').'\','.
        'vc.user_phone AS \''.__('Phone Number').'\','.
        'vc.user_email AS \''.__('Email').'\','.
        'vc.need AS \''.__('Keperluan').'\','.
        'vc.user_group AS \''.__('Kelompok Pengguna').'\','.
        'vc.topik AS \''.__('Topik').'\''.
		' FROM visitor_count AS vc WHERE vc.visitor_id=\''.$vid.'\'');
} else {
	$data = $dbs->query($_SESSION['xlsquery']);
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Form Konsultasi</title>
	<style type="text/css">
		body {
			font-family: 'Calibri', sans-serif;
			font-size: 11pt;
			/*line-height: 32px;*/
		}
		@media all {
		.page-break { display: none; }
		}
		@media print {
		    * { background: transparent !important; color: black !important; text-shadow: none !important; filter:none !important;
		    -ms-filter: none !important; } /* Black prints faster: sanbeiji.com/archives/953 */
		    p a, p a:visited { color: 444 !important; text-decoration: underline; }
		    p a[href]:after { content: " (" attr(href) ")"; }
		    abbr[title]:after { content: " (" attr(title) ")"; }
		    .ir a:after, a[href^="javascript:"]:after, a[href^=""]:after { content: ""; }  /* Don't show links for images, or javascript/internal links */
		    pre, blockquote { border: 1px solid 999; page-break-inside: avoid; }
		    thead { display: table-header-group; } /* css-discuss.incutio.com/wiki/Printing_Tables */
		    tr, img { page-break-inside: avoid; }
		    @page { margin: 0.5cm; }
		    p, h2, h3 { orphans: 3; widows: 3; }
		    h2, h3{ page-break-after: avoid; }
		    .hide-on-print { display: none !important; }
		    .print-only { display: block !important; }
		    .page-break { display: block; page-break-before: always; }
		}
		table { width: 100% }
		hr { border-style: dashed; margin-top: 36px;}
		table#header, #header th, #header td {border: 1px solid black;border-collapse: collapse;}
		table#meta, #meta th, #meta td {border: none;border-collapse: collapse;}
		table#meta { /*margin: 0.2cm;*/ border-spacing: 0px;}
		#page { width: 90%; margin: 1cm auto; }
		#page td { padding-bottom: 0.5cm; }
		div#checkbox{
			border:1px solid black;
			padding: 1px 10px;
			/*width: 15px;
			height: 15px;*/
			display: inline;
		}
	</style>
</head>
<body>
<?php while ($row = $data->fetch_assoc()) : 
if ($row != 1) {
	echo '<div class="page-break"></div>';
}
?>
<hr style="border: solid #FFF;">
<table id="header">
	<tr>
		<td width="25%" align="center"><img src="../../../../<?php echo $sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/' ?>images/logo.png" style="width: 90%;"></td>
		<td width="50%"><h3 align="center">FORMULIR TAMU LAYANAN INFORMASI</h3></td>
		<td width="25%">
			<table width="100%" id="meta">
				<tr>
					<td>Nomor Dok.</td>
					<td>:</td>
					<td width="50%"></td>
				</tr>
				<tr>
					<td>Revisi</td>
					<td>:</td>
					<td></td>
				</tr>
				<tr>
					<td>Tgl Terbit</td>
					<td>:</td>
					<td></td>
				</tr>
				<tr>
					<td>Halaman</td>
					<td>:</td>
					<td>1</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<div id="page">
<table>
	<tr>
		<td width="25%">Nama</td>
		<td width="1%">:</td>
		<td><?= $row['Nama Pengunjung']; ?></td>
	</tr>
	<!-- <tr>
		<td width="30%">Jenis Kelamin</td>
		<td width="1%">:</td>
		<td><?= $row[__('Gender')]; ?></td>
	</tr>	 -->
	<tr>
		<td>Instansi/Perusahaan</td>
		<td>:</td>
		<td><?= $row['Institusi']; ?></td>
	</tr>
	<tr>
		<td>Alamat</td>
		<td>:</td>
		<td><?= $row['Alamat']; ?></td>
	</tr>
	<!-- <tr>
		<td>Tanggal Lahir</td>
		<td>:</td>
		<td><?php // $row['']; ?></td>
	</tr> -->
	<tr>
		<td>No. Telp.</td>
		<td>:</td>
		<td><?= $row[__('Phone Number')]; ?></td>
	</tr>
	<tr>
		<td>Email</td>
		<td>:</td>
		<td><?= $row['Email']; ?></td>
	</tr>
	<tr>
		<td>Kelompok</td>
		<td>:</td>
		<td><?= $row['Kelompok Pengguna']; ?></td>
	</tr>
	<!-- <tr>
		<td>Informasi yang Dibutuhkan</td>
		<td>:</td>
		<td><?= $row['topik'] ?></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><hr></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><hr></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><hr></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><hr></td>
	</tr>
	<tr>
		<td>Tanggal</td>
		<td>:</td>
		<td><?= $row['Tanggal Konsultasi']; ?></td>
	</tr> -->
</table>
<br/>
Informasi yang dibutuhkan : <?= $row['Topik'] ?><br/>
<hr>
<hr>
<hr>
<hr>
<br>
<div id="checkbox"></div>&nbsp;&nbsp;Bersedia menerima informasi seputar standardisasi dan penilaian kesesuaian
<br>
<br>
<table>
	<tr>
		<td style="width: 70%;"></td>
		<td style="width: 30%;text-align: center;"><span id="dot-line">Jakarta, <?php echo utility::formatTanggalIndonesia($row['Tanggal Konsultasi'], false); ?></span><br/><br/><br/><br/><br/><br/>( ........................................ )</td>
	</tr>
</table>
<table id="header" style="width: 60%">
	<!--<tr>
		<td style="padding: 0.2cm" width="30%">No. Antrian:<br>#<?= $row['No Antrean']; ?></td>
		<td style="padding: 0.2cm">Dilayani oleh:<br><?= $_SESSION['realname'] ?></td>
	</tr>-->
	<tr>
		<td style="padding: 0.2cm" width="30%">No. Antrian:</td>
		<td style="padding: 0.2cm">Dilayani oleh:</td>
	</tr>
	<tr>
		<td style="padding: 0.2cm"><h1><b>#<?= $row['No Antrean']; ?></b></h1></td>
		<td style="padding: 0.2cm"><?= $_SESSION['realname'] ?></td>
	</tr>
</table>
</div>
<?php endwhile; ?>
<script type="text/javascript">
	self.print();
</script>
</body>
</html>