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
/**
$page_title = __('Local Repository');
?>
<div class="features">
	<div class="container">
		<div class="row">
			<div class="col-md-8"></div>
				<div class="col-md-4">
	  			<form action="index.php" method="get">
		  			<div class="input-group">
	  					<input type="hidden" name="p" value="localrepo">
	  					<input type="text" class="form-control" name="keywords" style="border:1px solid #ccc !important;min-height:34px !important;height:34px !important;" placeholder="Masukkan kata kunci..">
	  					<span class="input-group-btn">
	  						<button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
	  					</span>
		  			</div>
  				</form>
	  		</div>
	  	</div><br />
<?php
	$content = new Content();
	$total = 0;
	$keywords = '';
	if (isset($_GET['keywords'])) {
	  $keywords = trim($_GET['keywords']);
	}
	$local_r = $content->getContents($dbs, 10, $total, $keywords);
	if ($total > 0) {
	  echo '<div class="alert alert-info">'.__(sprintf('Ada %d koleksi local repository untuk anda.', $total)).'</div>';  
	} else {
	  echo '<div class="alert alert-warning">'.__('Maaf, koleksi masih kosong.').'</div>';  
	}
	
	foreach ($local_r as $l) {
		$author_name = '';
		$publisher = ($l['publisher_name'] != '')? $l['publisher_name'] : '-';
		$publish_year = ($l['publish_year'] != '')? $l['publish_year'] : ', -';
		$_author_q = $dbs->query('SELECT mst_author.* FROM mst_author INNER JOIN biblio_author ON mst_author.author_id = biblio_author.author_id WHERE biblio_id = '.$l['biblio_id']);

		while($_author_d = $_author_q->fetch_assoc()) {
		  $author_name .= $_author_d['author_name'].', ';
		}
		if ($sysconf['tg']['type'] == 'minigalnano') {
			$file = isset($l['image'])? $l['image'] : 'book.png';
            // $cover = 'lib/minigalnano/createthumb.php?filename='.$sysconf['tg']['relative_url'].'images/docs/'.urlencode($file).'&amp;width=137';
           	$cover = 'lib/minigalnano/createthumb.php?filename='.base64_encode($sysconf['tg']['relative_url'].'images/docs/'.urlencode($file)).'&amp;width=137';
            $cover_thumb = '<img itemprop="image" alt="'.sprintf('Image of %s', $l['title']).'" src="./'.$cover.'" border="0" alt="'.$l['title'].'" />';
        }
		echo '<div class="media">
		  <div class="col-md-2">'.$cover_thumb.'</div>
		  <div class="col-md-10">
			<h3 class="media-heading"><a href="index.php?p=show_detail&id='.$l['biblio_id'].'">'.$l['title'].'</a></h3>
			<p><span class="event-bold">Pengarang : &nbsp;</span>'.rtrim(trim($author_name), ',').'<br>
			<span class="event-bold">Penerbit : &nbsp;</span>'.$publisher.$publish_year.'<br>
			<span class="event-bold">ISBN/ISSN : &nbsp;</span>'.$l['isbn_issn'].'</p>
		  </div>
		</div>';
	}

	echo simbio_paging::paging($total, $sysconf['news']['num_each_page'], 5);
?>
	</div>
</div>
*/
?>
<div class="features" style="font-size:20px">
	<br>
	<ul >
		
		<a href="<?php echo 'index.php?p=repobuku'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = '';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getBuku($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('Buku Terbitan BSN (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('Buku Terbitan BSN (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';   
			}
		?>
		</a>
				
		<a href="<?php echo 'index.php?p=repomajalah'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = '';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getMajalah($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('Majalah SNI Valuasi (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('Majalah SNI Valuasi (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			}
		?>
		</a>	
		
		<a href="<?php echo 'index.php?p=repobsnweekly'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = 'repobuku';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getWeekly($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('BSN Weekly News (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('BSN Weekly News (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			}
		?>
		</a>
		
		<a href="<?php echo 'index.php?p=repoprosiding'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = '';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getProsiding($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('Prosiding dan Materi Seminar Lainnya (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('Prosiding dan Materi Seminar Lainnya (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			}
		?>
		</a>

		<a href="<?php echo 'index.php?p=repolaporankinerja'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = 'repobuku';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getKinerja($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('Laporan Kinerja / Laporan Tahunan (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('Laporan Kinerja / Laporan Tahunan (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			}
		?>
		</a>
	
		<a href="<?php echo 'index.php?p=repolaporanpenelitian'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = 'repobuku';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getPenelitian($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('Laporan Penelitian / Kajian (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('Laporan Penelitian / Kajian (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			}
		?>
		</a>
				
		<a href="<?php echo 'index.php?p=reposkripsi'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = 'repobuku';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getSkripsi($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('Skripsi / Tesis / Disertasi (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('Skripsi / Tesis / Disertasi (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			}
		?>
		</a>
		
		<a href="<?php echo 'index.php?p=repopublikasilain'?>">
		<?php
			$content = new Content();
			$total = 0;
			$keywords = 'repobuku';
			if (isset($_GET['keywords'])) {
			  $keywords = trim($_GET['keywords']);
			}
			$local_r = $content->getPublikasi($dbs, 10, $total, $keywords);
			if ($total > 0) {
			  echo '<li>'.__(sprintf('Publikasi Lainnya (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			} else {
			  echo '<li>'.__(sprintf('Publikasi Lainnya (%d koleksi)', $total)).'&nbsp;<span class="badge badge-primary">Lihat</span></li><br>';  
			}
		?>
		</a>
				
		<a href="http://js.bsn.go.id/index.php/standardisasi" target="blank">
			<li>Jurnal Standardisasi&nbsp;<span class="badge badge-primary">Lihat</span></li>
		</a>	
		<br>
						
		<a href="http://jurnalinstrumentasi.bsn.go.id/index.php/ji" target="blank">
			<li>Jurnal Instrumentasi&nbsp;<span class="badge badge-primary">Lihat</span></li>
		</a>	
		<br>
						
		<a href="http://sispk.bsn.go.id/SNI/DaftarList" target="blank">
			<li>Standar Nasional Indonesia&nbsp;<span class="badge badge-primary">Lihat</span></li>
		</a>	
		<br><br><br>
	
	</ul>
</div>