<?php
/**
 * Copyright (C) 2015, Arie Nugraha (dicarve@gmail.com)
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

require_once LIB.'content.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
?>
<div class="features">
	<div class="container news">
<?php
require_once SB.$sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/news_template.php';

if($sysconf['template']['theme'] == 'setneg'){
		echo '<div class="features"><div class="container">';
}

$page_title = __('Library News');
$objUtility = new Utility();

if(isset($_GET['id'])){
	// add count + 1
	$dbs->query("UPDATE setneg_berita SET berita_dibaca = berita_dibaca + 1 WHERE berita_id = '".$_GET['id']."';");

	// show single news
	$content = new Content();
	$news = $content->getSingleContent($dbs);
	$topnews = $dbs->query('SELECT * FROM setneg_berita WHERE
	ispublish = 1 ORDER BY berita_update_date DESC LIMIT 5');

	echo '<div class="col-md-8">';
	if(!empty($news)){
		echo '<div class="blog_box1">';
		echo '<dl class="item_info_dl">';
		echo '<h3><font color="black">'.$news['berita_judul'].'</font></h3>';
		echo '<dd><address class="item_createdby">Oleh '.$news['realname'].' &mdash;</address></dd>';
		echo '<dd><time datetime="'.$objUtility->formatTanggalIndonesia($news['berita_update_date']).'" class="item_published">&nbsp;<i class="fa fa-clock-o"></i> '.$objUtility->formatTanggalIndonesia($news['berita_update_date']).'</time></dd>';
		echo '<count style="float:right;" title="Berita dibaca sebanyak '.$news['berita_dibaca'].' kali">&nbsp;<i class="fa fa-eye"></i> '.str_replace('~', '&nbsp;', str_pad($news['berita_dibaca'], 3, "~", STR_PAD_LEFT)).'</count>';
		echo '</dl>';
		echo '</div>';
		echo $news['berita_detail'];
		echo '<script>';
		echo '$(document).ready(function(){ $(".news img").addClass("img-thumbnail"); });';
		echo '</script>';
	}else{
		echo '<div class="alert alert-warning">'.__('Maaf, berita yang Anda cari tidak ditemukan.').'</div>';  
	}
	echo '</div>';
	echo '<div class="col-md-4">';
	echo '<h2>Berita Terbaru</h2>';
	echo '<div class="news">';
	echo '<div class="section-content">';
	if ($num_rows = $topnews->num_rows){
		while ($news = $topnews->fetch_assoc()){
			echo '<article>';
			echo '<figure class="date"><i class="fa fa-file-o"></i> '.$objUtility->formatTanggalIndonesia($news['berita_update_date']).'</figure>';
			echo '<h4><a href="index.php?p=news&id='.$news['berita_id'].'">'.$news['berita_judul'].'</a></h4>';
			echo '</article>';
		}
	}
	echo '</div>';
	echo '</div>';
	echo '<a class="read-more" href="index.php?p=news">Semua berita</a>';
	echo '</div>';
}else{
	// if($sysconf['template']['theme'] == 'setneg'){
	  	echo '<div class="row"><div class="col-md-8"></div>';
	  	echo '<div class="col-md-4">
	  			<form action="index.php" method="get">
		  			<div class="input-group">
	  					<input type="hidden" name="p" value="news">
	  					<input type="text" class="form-control" name="keywords" style="border:1px solid #ccc !important;min-height:34px !important;height:34px !important;" placeholder="Masukkan kata kunci..">
	  					<span class="input-group-btn">
	  						<button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
	  					</span>
		  			</div>
					</form>
	  		</div></div><br />';
	// }
	$keywords = null;
	if (isset($_GET['keywords'])) {
	  $keywords = trim($_GET['keywords']);
	}

	$content = new Content();
	$total = 0;
	$content_list = $content->getContents($dbs, 10, $total, $keywords);
	if ($total > 0) {
	  echo '<div class="alert alert-info">'.__(sprintf('Ada %d berita untuk Anda!', $total)).'</div>';  
	} else {
	  //echo '<div class="alert alert-warning">'.__('Sorry, we don\'t have any news for you yet.').'</div>';  
	  echo '<div class="alert alert-warning">'.__('Maaf, belum ada berita untuk Anda.').'</div></div></div>';  
	}


	foreach ($content_list as $c) {
	    $summary = Content::createSummary($c['berita_sinopsis'], 500);
	    echo news_list_tpl($c['berita_judul'], $c['berita_id'], $c['sampul_berita'], $c['realname'], $c['berita_update_date'], $summary, NULL, $objUtility);
	}

	echo simbio_paging::paging($total, $sysconf['news']['num_each_page'], 5);

}

if($sysconf['template']['theme'] == 'setneg'){
	echo '</div></div>';
}?>
</div>
</div>