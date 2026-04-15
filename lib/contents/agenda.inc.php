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
	<div class="container">
<?php

$page_title = __('Agenda');
$objUtility = new utility();

if(isset($_GET['id'])){
	// show single content
	$content = new Content();
	$agenda = $content->getSingleContent($dbs);

	$topagenda = $dbs->query('SELECT * FROM setneg_agenda WHERE
	ispublish = 1 ORDER BY agenda_update_date DESC LIMIT 5');

	echo '<div class="col-md-8">';
	if(!empty($agenda)){
		$tgl = '';
		if($agenda['agenda_tanggal_mulai'] == $agenda['agenda_tanggal_selesai']){
			$tgl = date('d M Y', strtotime($agenda['agenda_tanggal_mulai']));
		}else{
			if((date('m', strtotime($agenda['agenda_tanggal_mulai'])) == date('m', strtotime($agenda['agenda_tanggal_selesai']))) AND (date('Y', strtotime($agenda['agenda_tanggal_mulai'])) == date('Y', strtotime($agenda['agenda_tanggal_selesai'])))){
				$tgl = date('d', strtotime($agenda['agenda_tanggal_mulai'])).' - '.date('d', strtotime($agenda['agenda_tanggal_selesai'])).' '.date('M Y', strtotime($agenda['agenda_tanggal_mulai']));
			}if((date('m', strtotime($agenda['agenda_tanggal_mulai'])) != date('m', strtotime($agenda['agenda_tanggal_selesai'])) OR (date('Y', strtotime($agenda['agenda_tanggal_mulai'])) != date('Y', strtotime($agenda['agenda_tanggal_selesai']))))){
				$tgl = date('d M Y', strtotime($agenda['agenda_tanggal_mulai'])).' - '.date('d M Y', strtotime($agenda['agenda_tanggal_selesai']));
			}
		}
		echo '<div class="but_list">
					<div class="events_box">
						<div class="event_left">
							<div class="event_left-item">
								<div class="icon_2"><i class="fa fa-calendar"></i>'.$tgl.'</div>
								<div class="icon_2"><i class="fa fa-clock-o"></i>'.$agenda['agenda_jam_mulai'].' - '.$agenda['agenda_jam_selesai'].'</div>
								<div class="icon_2"><i class="fa fa-location-arrow"></i>'.$agenda['agenda_lokasi'].'</div>
							</div>
						</div>
						<div class="event_right">
							  <h3>'.$agenda['agenda_judul'].'</h3>
							  <p>'.$agenda['agenda_detail'].'</p>
							  
						</div>
						<div class="clearfix"></div>
				   </div>
				</div>';
	}else{
		echo '<div class="alert alert-warning">'.__('Maaf, agenda yang Anda cari tidak ditemukan.').'</div></div></div>';  
	}
	echo '</div>';
	echo '<div class="col-md-4">';
	echo '<h2>Agenda Terbaru</h2>';
	echo '<div class="news">';
	echo '<div class="section-content">';
	if ($num_rows = $topagenda->num_rows){
		while ($agendas = $topagenda->fetch_assoc()){
			echo '<article>';
			echo '<figure class="date"><i class="fa fa-file-o"></i> '.$objUtility->formatTanggalIndonesia($agendas['agenda_update_date']).'</figure>';
			echo '<h4><a href="index.php?p=agenda&id='.$agendas['agenda_id'].'">'.$agendas['agenda_judul'].'</a></h4>';
			echo '</article>';
		}
	}
	echo '</div>';
	echo '</div>';
	echo '<a class="read-more" href="index.php?p=agenda">Semua agenda</a>';
	echo '</div>';
}else{
	echo '<div class="row">
			<div class="col-md-8"></div>
				<div class="col-md-4">
	  			<form action="index.php" method="get">
		  			<div class="input-group">
	  					<input type="hidden" name="p" value="agenda">
	  					<input type="text" class="form-control" name="keywords" style="border:1px solid #ccc !important;min-height:34px !important;height:34px !important;" placeholder="Masukkan kata kunci..">
	  					<span class="input-group-btn">
	  						<button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
	  					</span>
		  			</div>
  				</form>
	  		</div>
	  	</div><br />';
	$keywords = null;
	if (isset($_GET['keywords'])) {
	  $keywords = trim($_GET['keywords']);
	}

	$content = new Content();
	$total = 0;
	$content_list = $content->getContents($dbs, 10, $total, $keywords);
	if ($total > 0) {
	  echo '<div class="alert alert-info">'.__(sprintf('Ada %d agenda untuk anda!', $total)).'</div>';  
	} else {
	  echo '<div class="alert alert-warning">'.__('Maaf, belum ada agenda untuk Anda.').'</div></div></div>';  
	}


	foreach ($content_list as $c) {
		$summary = Content::createSummary($c['agenda_detail'], 300);
		if($c['agenda_tanggal_mulai'] == $c['agenda_tanggal_selesai']){
			$tgl = date('d M Y', strtotime($c['agenda_tanggal_mulai']));
		}else{
			if((date('m', strtotime($c['agenda_tanggal_mulai'])) == date('m', strtotime($c['agenda_tanggal_selesai']))) AND (date('Y', strtotime($c['agenda_tanggal_mulai'])) == date('Y', strtotime($c['agenda_tanggal_selesai'])))){
				$tgl = date('d', strtotime($c['agenda_tanggal_mulai'])).' - '.date('d', strtotime($c['agenda_tanggal_selesai'])).' '.date('M Y', strtotime($c['agenda_tanggal_mulai']));
			}if((date('m', strtotime($c['agenda_tanggal_mulai'])) != date('m', strtotime($c['agenda_tanggal_selesai'])) OR (date('Y', strtotime($c['agenda_tanggal_mulai'])) != date('Y', strtotime($c['agenda_tanggal_selesai']))))){
				$tgl = date('d M Y', strtotime($c['agenda_tanggal_mulai'])).' - '.date('d M Y', strtotime($c['agenda_tanggal_selesai']));
			}
		}
		echo '<div class="but_list">
					<div class="events_box">
						<div class="event_left">
							<div class="event_left-item">
								<div class="icon_2"><i class="fa fa-calendar"></i>'.$tgl.'</div>
								<div class="icon_2"><i class="fa fa-clock-o"></i>'.$c['agenda_jam_mulai'].' - '.$c['agenda_jam_selesai'].'</div>
								<div class="icon_2"><i class="fa fa-location-arrow"></i>'.$c['agenda_lokasi'].'</div>
							</div>
						</div>
						<div class="event_right">
							  <h4><a href="index.php?p=agenda&id='.$c['agenda_id'].'">'.$c['agenda_judul'].'</a></h4>
							  <p>'.$summary.'" ... <br /><a href="index.php?p=agenda&id='.$c['agenda_id'].'">Baca Selengkapnya</a></p>
							  
						</div>
						<div class="clearfix"></div>
				   </div>
				</div>';
	}

	echo simbio_paging::paging($total, $sysconf['news']['num_each_page'], 5);
}
?>
	</div>
</div>