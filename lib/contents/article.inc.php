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
require_once SB.$sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/article_template.php';
if($sysconf['template']['theme'] == 'setneg'){
	echo '<div class="features"><div class="container">';
}

$page_title = __('Artikel');

$utility = new Utility();

if(isset($_GET['id'])){
	// show single content
	$content = new Content();
	$article = $content->getSingleContent($dbs);
	$toparticle = $dbs->query('SELECT * FROM setneg_artikel WHERE
	ispublish = 1 ORDER BY artikel_update_date DESC LIMIT 5');

	echo '<div class="col-md-8">';
	if(!empty($article)){
		echo '<div class="blog_box1">';
		echo '<dl class="item_info_dl">';
		echo '<h2><font color="black">'.$article['artikel_judul'].'</font></h2>';
		echo '<dd>';
		echo '<address class="item_createdby">Oleh '.$article['realname'].' &mdash; </address>';
		echo '</dd>';
		echo '<dd>';
		echo '<time datetime="'.$article['artikel_update_date'].'" class="item_published">&nbsp;<i class="fa fa-clock-o"></i> '.$utility->formatTanggalIndonesia($article['artikel_update_date']).'</time>';
		echo '</dd>';
		echo '</dl>';
		echo $article['artikel_detail'];
		echo '<p>______________________________</p>';
		echo '<p>Sumber : <a href="'.$article['artikel_sumber'].'" target="_blank">'.$article['artikel_sumber'].'</a></p>';
		echo '<p>Penulis : '.$article['artikel_penulis'].'</p>';
		echo '<p>Kata kunci : '.$article['artikel_katakunci'].'</p>';
		echo '<p>Lampiran file : <a itemprop="name" property="name" target="_blank" title="'.$article['artikel_file'].'" href="./index.php?p=fstream&artikel=1&fname='.$article['artikel_file'].'" width="780" height="520">'.$article['artikel_file'].'</a></p>';
		echo '</div>';
	}else{
		echo '<div class="alert alert-warning">'.__('Sorry, the article that you looking for is not found.').'</div></div></div>';  
	}
	echo '</div>';
	echo '<div class="col-md-4">';
	echo '<h2>Artikel Terbaru</h2>';
	echo '<div class="news">';
	echo '<div class="section-content">';
	if ($num_rows = $toparticle->num_rows){
		while ($artikel = $toparticle->fetch_assoc()){
			echo '<article>';
			echo '<figure class="date"><i class="fa fa-file-o"></i> '.$utility->formatTanggalIndonesia($article['artikel_update_date']).'</figure>';
			echo '<h4><a href="index.php?p=article&id='.$artikel['artikel_id'].'">'.$artikel['artikel_judul'].'</a></h4>';
			echo '</article>';
		}
	}
	echo '</div>';
	echo '</div>';
	echo '<a class="read-more" href="index.php?p=article">Semua artikel</a>';
	echo '</div>';
}else{
	if($sysconf['template']['theme'] == 'setneg'){
		  echo '<div class="row"><div class="col-md-8"></div>';
		  echo '<div class="col-md-4">
		  			<form action="index.php" method="get">
			  			<div class="input-group">
		  					<input type="hidden" name="p" value="article">
		  					<input type="text" class="form-control" name="keywords" style="border:1px solid #ccc !important;min-height:34px !important;height:34px !important;" placeholder="Masukkan kata kunci..">
		  					<span class="input-group-btn">
		  						<button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
		  					</span>
			  			</div>
	  				</form>
		  		</div></div><br />';
	}
	$keywords = null;
	if (isset($_GET['keywords'])) {
	  $keywords = trim($_GET['keywords']);
	}

	$content = new Content();
	$total = 0;
	$content_list = $content->getContents($dbs, 10, $total, $keywords);
	if ($total > 0) {
	  echo '<div class="alert alert-info">'.__(sprintf('Ada %d artikel untuk anda!', $total)).'</div>';  
	} else {  
	  echo '<div class="alert alert-warning">'.__('Maaf, belum ada artikel untuk anda.').'</div></div></div>';  
	}


	foreach ($content_list as $c) {
	    //$summary = Content::createSummary($c['artikel_sinopsis'], 500);
	    echo article_list_tpl($c['artikel_judul'], $c['artikel_id'], $c['realname'], $c['artikel_create_date'], $c['artikel_sinopsis'], NULL, $utility);
	}

	echo simbio_paging::paging($total, $sysconf['news']['num_each_page'], 5);
}
if($sysconf['template']['theme'] == 'setneg'){
	echo '</div></div>';
}