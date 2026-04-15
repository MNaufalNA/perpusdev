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

if(isset($_POST['putcomment'])){
	if(empty($_POST['kritik']) && empty($_POST['saran'])){
		utility::jsAlert(__('Field kotak saran harus terisi minimal salah satunya.'));
	}else{
		$nama = $_SESSION['m_name'];
		$institusi = $_SESSION['m_institution'];
		$kritik = $_POST['kritik'];
		$saran = $_POST['saran'];
		$dbs->query("INSERT INTO setneg_kotaksaran (ks_nama, ks_asal, ks_kritik, ks_saran, ks_create_date, ispublish) VALUES ('$nama', '$institusi', '$kritik', '$saran', NOW(), 0)");
		utility::writeLogs($dbs, 'staff', $_SESSION['mid'], 'membership', $_SESSION['m_name'].' ADD kritik ('.$kritik.') & saran ('.$saran.')');
		utility::jsAlert(__('Terima kasih telah mengisi kotak saran.'));
	}
}

?>

<div class="admission">
   <div class="container">
		<div class="col-md-4">
			<form class="comment-form" action="index.php?p=kotaksaran" method="post">
			 	<h4>Kotak Saran</h4>
				<div class="input-group input-group1">
					<textarea name="kritik" aria-required="true" id="kritik" rows="1" class="form-control has-dark-background" placeholder="Kritik"></textarea>
				</div>
				<div class="input-group input-group1">
					<textarea name="saran" aria-required="true" id="saran" rows="1" class="form-control has-dark-background" placeholder="Saran"></textarea>
				</div>
				<input name="putcomment" type="submit" id="submit" class="course-submit" value="Submit">
           </form>
		</div>
		<div class="col-md-8">
<?php
	$keywords = null;
	if (isset($_GET['keywords'])) {
	  $keywords = trim($_GET['keywords']);
	}
	echo '<div class="comment_section">';
	$content = new Content();
	$total = 0;
	$content_list = $content->getContents($dbs, 10, $total, $keywords);
	if ($total > 0) {
	  echo '<h4>'.__(sprintf('We have %d comments for you!', $total)).'</h4>';
	  echo '<ul class="comment-list">';
	} else {
	  echo '<h4>'.__('Sorry, we don\'t have any comments for you yet.').'</h4></div></div></div>';  
	}


	foreach ($content_list as $c) { ?>
	  <li>
		 <div class="author-box">
		   <div class="author-box_left"><img src="template/setneg/images/author.png" class="img-responsive" alt=""/></div>
		   <div class="author-box_right">
			<h5><a href="#"><?php echo $c['ks_nama']; ?></a><small><?php echo ' '.$c['ks_asal']; ?></small></h5>
			<span class="m_1"><?php echo date('d M Y H:i:s', strtotime($c['ks_create_date']))?></span>
			<p><?php echo isset($c['ks_kritik'])? "<strong><em>Kritik - </em></strong>".$c['ks_kritik']."<br>" : ''; ?>
			<?php echo isset($c['ks_saran'])? "<strong><em>Saran - </em></strong>".$c['ks_saran'] : ''; ?></p>
		  </div> 
		  <div class="clearfix"> </div>
		 </div>
	  </li>
<?php if(isset($c['ks_tanggapan'])){?>
		<ul class="children">
			<li>
			 <div class="author-box">
			   <div class="author-box_left"><img src="template/setneg/images/author.png" class="img-responsive" alt=""/></div>
			   <div class="author-box_right">
				<h5><a href="#"><?php echo $c['realname']?></a></h5>
				<span class="m_1"><?php echo date('d M Y H:i:s', strtotime($c['ks_tanggapan_date'])); ?></span>
				<p><?php echo $c['ks_tanggapan']; ?></p>
			  </div> 
			 </div>
		  </li>
		</ul>
<?php	}} ?>
	</ul>
<?php
	echo simbio_paging::paging($total, $sysconf['news']['num_each_page'], 5);
?>
	</div></div></div></div>