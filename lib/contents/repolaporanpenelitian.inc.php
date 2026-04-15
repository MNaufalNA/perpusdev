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

$page_title = __('Laporan Penelitian / Kajian - Repositori Institusi');
?>
<div class="features">
	<div class="container">
		<div class="row">
			<form action="index.php" method="get">
				<div class="col-md-10">
					<input type="hidden" name="p" value="redirect">
					<input type="hidden" name="to" value="repolaporanpenelitian">
					<div class="row">
						<div class="col-md-3">
							<input type="text" class="form-control" name="title" placeholder="Judul">
						</div>
						<div class="col-md-3">
							<input type="text" class="form-control" name="author" placeholder="Pengarang">
						</div>
						<div class="col-md-3">
							<input type="text" class="form-control" name="subject" placeholder="Subjek">
						</div>
						<div class="col-md-3">
							<input type="text" class="form-control" name="isbn" placeholder="ISBN/ISSN">
						</div>
					</div>
				</div>
				<div class="col-md-2">
					<button type="submit" class="form-control btn btn-success text-center"><i class="fa fa-search"></i> Cari</button>
				</div>
			</form>
			<!-- <div class="col-md-8"></div>
			<div class="col-md-4">
				<form action="index.php" method="get">
					<div class="input-group">
						<input type="hidden" name="p" value="repolaporanpenelitian">
						<input type="text" class="form-control" name="keywords" style="border:1px solid #ccc !important;min-height:34px !important;height:34px !important;" placeholder="Masukkan kata kunci..">
						<span class="input-group-btn">
							<button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
						</span>
					</div>
				</form>
			</div> -->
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