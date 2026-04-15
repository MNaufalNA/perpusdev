<?php

/**
 * Copyright (C) 2016  c0jack (c0jack@outlook.com)
 *
 * This file is related to SLiMS (Senayan Library Management System.
 * It is an integrated part of SLiMS distribution. Do not delete
 * this file.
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

// be sure that this file not accessed directly
if (!defined('INDEX_AUTH')) {
    die("can not access this file directly");
} elseif (INDEX_AUTH != 1) { 
    die("can not access this file directly");
}

$version = "c42bab9fd2925ceb03f7dd9cfb3b6342027c877b";

require_once LIB.'content.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
global $dbs;

if (!utility::isMemberLogin()) {
	header('Location: index.php?p=member&redirect=usulbuku');
}

if(isset($_POST['usulbuku'])){
	if(empty($_POST['title']) && empty($_POST['author']) && empty($_POST['edition']) && empty($_POST['publisher']) && empty($_POST['place_published']) && empty($_POST['year_published']) && empty($_POST['note'])){
		utility::jsAlert(__('Anda tidak melakukan input apapun.'));
	}elseif(empty($_POST['title'])){
		utility::jsAlert(__('Judul tidak boleh kosong.'));
	}else{
		$nama = $_SESSION['m_name'];
		$institusi = $_SESSION['m_institution'];
		$title = $_POST['title'];
		$author = $_POST['author'];
		$edition = $_POST['edition'];
		$publisher = $_POST['publisher'];
		$place_published = $_POST['place_published'];
		$year_published = $_POST['year_published'];
		$note = $_POST['note'];
		$dbs->query("INSERT INTO setneg_usulanbuku (ub_nama, ub_asal, ub_judul, ub_pengarang, ub_edisi, ub_penerbit, ub_tempat_terbit, ub_tahun_terbit, ub_catatan, ub_create_by, ub_create_date, ispublish) VALUES ('$nama', '$institusi', '$title', '$author', '$edition', '$publisher', '$place_published', '$year_published', '$note', '".$_SESSION['mid']."', NOW(), 0)");
		utility::writeLogs($dbs, 'member', $_SESSION['mid'], 'membership', $_SESSION['m_name'].' ADD usulan buku ('.$title.')');
		utility::jsAlert(__('Terima kasih telah memberikan usulan buku baru.'));
	}
}

?>

<div class="admission">
   <div class="container">
		<div class="col-md-4 verticalalign">
			<form class="comment-form" action="index.php?p=usulbuku" method="post">
			 	<h4>Usulan Buku</h4>
				 <div class="input-group1">
					<input type="text" name="title" aria-required="true" id="title" class="form-control has-dark-background" placeholder="Judul"/>
				</div>
				<div class="input-group1">
					<input type="text" name="author" aria-required="true" id="author" class="form-control has-dark-background" placeholder="Pengarang"/>
				</div>
				<div class="input-group1">
					<input type="text" name="edition" aria-required="true" id="edition" class="form-control has-dark-background" placeholder="Edisi"/>
				</div>
				<div class="input-group1">
					<input type="text" name="publisher" aria-required="true" id="publisher" class="form-control has-dark-background" placeholder="Penerbit"/>
				</div>
				<div class="input-group1">
					<input type="text" name="place_published" aria-required="true" id="place_published" class="form-control has-dark-background" placeholder="Tempat terbit"/>
				</div>
				<div class="input-group1">
					<input type="text" name="year_published" aria-required="true" id="year_published" class="form-control has-dark-background" placeholder="Tahun terbit"/>
				</div>
				<div class="input-group1">
					<textarea name="note" aria-required="true" id="note" rows="1" class="form-control has-dark-background" placeholder="Catatan"></textarea>
				</div>
				<input name="usulbuku" type="submit" id="submit" class="course-submit" value="Submit">
           </form>
		</div>
		<div class="col-md-8">
<?php
	$keywords = null;

	echo '<div class="comment_section">';
	$content = new Content();
	$total = 0;
	$content_list = $content->getContents($dbs, 10, $total, $keywords);
	if ($total > 0) {
	  echo '<h4>'.__(sprintf('Ada %d usulan buku!', $total)).'</h4>';
	  echo '<ul class="comment-list">';
	} else {
	  echo '<h4>'.__('Anda belum pernah mengusulkan buku.').'</h4></div></div></div>';  
	}


	foreach ($content_list as $c) { ?>
	  <li>
		 <div class="author-box">
		   <div class="author-box_left"><img src="template/setneg/images/author.png" class="img-responsive" alt=""/></div>
		   <div class="author-box_right">
			<h5><a href="#"><?php echo $c['ub_nama']; ?></a><small><?php echo ' '.$c['ub_asal']; ?></small></h5>
			<span class="m_1"><?php echo date('d M Y H:i:s', strtotime($c['ub_create_date']))?></span>
			<p>
			<?php 
				echo $c['ub_judul']; 
				echo empty($c['ub_pengarang']) ? '' : ' oleh ' . $c['ub_pengarang'];
				echo empty($c['ub_edisi']) ? '' : ' edisi ' . $c['ub_edisi'];
				echo empty($c['ub_penerbit']) ? '' : ' diterbitkan oleh ' . $c['ub_penerbit'];
				echo empty($c['ub_tempat_terbit']) ? '' : ' diterbitkan di ' . $c['ub_tempat_terbit'];
				echo empty($c['ub_tahun_terbit']) ? '' : ' tahun ' . $c['ub_tahun_terbit'];
				echo empty($c['ub_catatan']) ? '' : '<br><strong>Catatan :</strong> ' . $c['ub_catatan'];
			?>
			</p>
			<p><?php
				echo empty($c['ub_status_usulan']) ? '' : 'Status: ' . $c['ub_status_usulan'];	
			?></p>
		  </div> 
		  <div class="clearfix"> </div>
		 </div>
	  </li>
	
<?php
	}
	echo '</ul>';
	echo '<table style="border:1px solid #e2e2e3;" width=100%>';
	echo '<tr>';
	echo '<td style="padding:5px;color:#777;font-style:italic;">Informasi lebih lanjut mengenai proses usulan buku Anda, silakan menghubungi Subbidang Pengadaan, Pengolahan dan Pengindeksan Sumber Informasi, Bidang Dokumentasi dan Perpustakaan, Pusido - BSN</td>';
	echo '</tr>';
	echo '</table>';
	echo simbio_paging::paging($total, $sysconf['news']['num_each_page'], 5);
?>
</div></div></div></div>