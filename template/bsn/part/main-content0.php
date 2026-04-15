<?php
	$objUtility = new Utility();
	if(( isset($_GET['search']) || isset($_GET['title']) || isset($_GET['keywords']) || isset($_GET['p']))) {
		if(isset($_GET['p'])){
			switch($_GET['p']){
				case 'role':
					$curr_page = 'Tugas & Fungsi';
					$desc = '';
					break;
				case 'tugas-dan-fungsi':
					$curr_page = 'Tugas & Fungsi';
					$desc = 'Menjelaskan mengenai tugas Perpustakaan Kementerian Sekretariat Negara dalam melaksanakan pengelolaan perpustakaan di bidang administrasi perpustakaan dan pengembangan serta perawatan bahan pustaka';
					break;
				case 'librarian':
					$curr_page = 'Pustakawan';
					$desc = '';
					break;
				case 'rules':
					$curr_page = 'Tata Tertib';
					$desc = '';
					break;
				case 'news':
					$curr_page = 'Berita';
					$desc = 'Menu ini memuat perkembangan kabar dan informasi terkini tentang Perpustakaan Kementerian Sekretariat Negara, ditulis untuk disampaikan kepada para pengunjung dan masyarakat umum';
					break;
				case 'agenda':
					$curr_page = 'Agenda';
					$desc = 'Melalui menu ini, pengunjung dapat mengetahui informasi acara meliputi nama acara, deskripsi acara, tanggal, waktu dan lokasi acara yang akan diselenggarakan oleh Perpustakaan Kementerian Sekretariat Negara';
					break;
				case 'article':
					$curr_page = 'Artikel';
					$desc = 'Menu Artikel di Perpustakaan Kementerian Sekretariat Negara memuat tulisan/artikel yang bisa dibaca oleh umum. Menu ini juga dilengkapi dengan form pencarian yang diharapkan dapat membantu pengunjung dalam mencari artikel';
					break;
				case 'contact':
					$curr_page = 'Kontak';
					$desc = '';
					break;
				case 'organisasi':
					$curr_page = 'Struktur Organisasi';
					$desc = 'Struktur organisasi memuat informasi susunan organisasi Perpustakaan Kementerian Sekretariat Negara berupa foto profil, jabatan, nama, nomor induk pegawai, tempat tanggal lahir dan golongan jabatan';
					break;
				case 'keanggotaan':
					$curr_page = 'Keanggotaan';
					$desc = 'Dalam menu ini disampaikan informasi keanggotaan meliputi deskripsi keanggotaan, syarat pendaftaran, sanksi, prosedur peminjaman, koleksi yang tidak dapat dipinjam dan peraturan bagi pengunjung Perpustakaan Kementerian Sekretariat Negara';
					break;
				case 'lain':
					$curr_page = 'Peraturan Lain';
					$desc = 'Menu ini memuat peraturan-peraturan lain yang berhubungan dengan Perpustakaan Kementerian Sekretariat Negara baik yang tercantum dalam Peraturan Menteri, Undang-undang maupun Standar Nasional Perpustakaan';
					break;
				case 'video':
					$curr_page = 'Video';
					$desc = 'Pada menu ini berisi daftar data-data video mengenai Perpustakaan Kementerian Sekretariat Negara dapat dilihat dan diputar oleh pengunjung dengan cara klik tombol Play pada setiap video';
					break;
				case 'libinfo':
					$curr_page = 'Informasi & Kontak';
					$desc = 'Dalam menu ini disediakan informasi kontak Perpustakaan Kementerian Sekretariat Negara yang dapat dihubungi meliputi alamat, nomor telepon, nomor fax, email dan jam layanan ';
					break;
				case 'book':
					$curr_page = 'Buku';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian buku dan mendapatkan informasi detail terkait daftar koleksi buku yang dimiliki Perpustakaan Kementerian Sekretariat Negara';
					break;
				case 'ebook':
					$curr_page = 'E-Book';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian ebook dan mendapatkan informasi detail terkait daftar koleksi ebook yang dimiliki Perpustakaan Kementerian Sekretariat Negara';
					break;
				case 'localrepo':
					$curr_page = 'Local Repository';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian local repository / local content dan mendapatkan informasi detail terkait daftar koleksi local repository / local content yang dimiliki Perpustakaan Kementerian Sekretariat Negara';
					break;
				case 'help':
					$curr_page = 'FAQ';
					$desc = __('Dalam menu ini berisi daftar pertanyaan yang sering ditanyakan (Frequently Asked Question) disertai dengan jawabannya yang akan membantu pengunjung ketika memiliki pertanyaan yang sama dengan pengunjung lain');
					break;
				case 'member':
					$curr_page = $is_member_login? 'Hai, '.$_SESSION['m_name'] : __('Library Member Login');
					$desc = $is_member_login? __('Welcome to Member\'s Area where you can view your current loan information and view your membership status.') : __('Please insert your member ID and password given by library system administrator. If you are library\'s member and don\'t have a password yet, please contact library staff.');
					break;
				case 'login':
					$curr_page = 'Login Pustakawan';
					$desc = 'Masukan username serta password untuk masuk sebagai ADMINISTRATOR. Di dalam halaman Administrator, Anda memiliki hak akses penuh terhadap aplikasi Perpustakaan Kementerian Sekretariat Negara.';
					break;
				case 'show_detail':
					$curr_page = 'Detail Pencarian';
					$desc = 'Rincian Informasi Detail Hasil Pencarian';
					break;
				default:
					$curr_page = '';
					$desc = '';
					break;
			}
		}else{
			if(isset($_GET['search']) || isset($_GET['advsearch'])){
				$curr_page = 'Hasil Pencarian Dengan Kata Kunci';$desc = '';
			}else{
				$curr_page = $desc = '';
			}
		}
		
	?>
	<div class="courses_banner">
  	<div class="container">
  		<h3><?php echo $curr_page; ?></h3>
  		<p class="description">
             <?php echo $desc; ?>
        </p>
        <div class="breadcrumb1">
            <ul>
                <li class="icon6"><a href="index.php">Beranda</a></li>
                <li class="current-page"><?php echo $curr_page; ?></li>
            </ul>
        </div>
  	</div>
  </div>
  <?php if(isset($_GET['search']) || (isset($_GET['p']) && $_GET['p'] == 'show_detail')) {?>
  <div class="details">
       <div class="container">
       	<form method="get" action="index.php">
		 <div class="col-sm-10">   
			<div class="col-sm-3">           			
    		  <div class="input-group">
                <input class="form-control has-dark-background" name="title" id="title" placeholder="Judul" type="text">
              </div>
			</div>
			<div class="col-sm-3">           			
    		  <div class="input-group">
                <input class="form-control has-dark-background" name="author" id="author" placeholder="Pengarang" type="text">
              </div>
			</div>
			<div class="col-sm-3">           			
    		  <div class="input-group">
                <input class="form-control has-dark-background" name="subject" id="subject" placeholder="Subjek" type="text">
              </div>
			</div>
		     <div class="col-sm-3">
		     	<div class="input-group">
		     		<input class="form-control has-dark-background" name="isbn" id="isbn" placeholder="ISBN/ISSN" type="text">
		     	</div>
			 </div>
			 <div class="clearfix"></div>
		  </div> 
		  <div class="col-sm-2 submit_button"> 
		  		<input type="hidden" name="advsearch" value="1">
		   	     <input type="submit" name="search" value="Cari">
		   	  </form>
		   </div>
		   <div class="clearfix"></div>
		   <br>
	     </div>
     </div>   
  <?php } ?>
  <div class="container">
<?php	echo trim($main_content); ?>
  </div>
<?php }else{ ?>
	<!-- banner -->
	<div class="container">
	<div class="banner">
	<!-- banner Slider starts Here -->
	<script src="<?php echo $sysconf['template']['dir']; ?>/setneg/js/responsiveslides.min.js"></script>
	 <script>
		// You can also use "$(window).load(function() {"
		$(function () {
		  // Slideshow 4
		  $("#slider3").responsiveSlides({
			auto: true,
			pager: true,
			nav: true,
			speed: 500,
			namespace: "callbacks",
			before: function () {
			  $('.events').append("<li>before event fired.</li>");
			},
			after: function () {
			  $('.events').append("<li>after event fired.</li>");
			}
		  });
	
		});
	  </script>
	<!--//End-slider-script -->
	<div  id="top" class="callbacks_container">
		<ul class="rslides" id="slider3">
<?php 
// query latest book
$banner = $dbs->query('SELECT * FROM setneg_banner WHERE ispublish = 1 ORDER BY banner_create_date DESC');
if ($num_rows = $banner->num_rows) :
	while ($b = $banner->fetch_assoc()) : 
?>
			<li>
				<?php echo !empty($b['banner_link'])? '<a href="index.php?'.$b['banner_link'].'">' : ''; ?>
					<div class="banner-bg" style="background:url(./images/banner/<?php echo $b['banner_file']; ?>) no-repeat center top;">
						<div class="container">
							<div class="banner-info">
								<h3><?php echo $b['banner_judul']; ?></h3>
								<p><?php echo $b['banner_sub_judul']; ?></p>
							</div>
						</div>
					</div>
				<?php echo !empty($b['banner_link'])? '</a>' : ''; ?>
			</li>
<?php
	endwhile;
endif;
?>
		</ul>
	</div>
</div>
</div>
	<div class="details">
       <div class="container">
       	<form method="get" action="index.php">
		 <div class="col-sm-10">   
			<div class="col-sm-3">           			
    		  <div class="input-group">
                <input class="form-control has-dark-background" name="title" id="title" placeholder="Judul" type="text">
              </div>
			</div>
			<div class="col-sm-3">           			
    		  <div class="input-group">
                <input class="form-control has-dark-background" name="author" id="author" placeholder="Pengarang" type="text">
              </div>
			</div>
			<div class="col-sm-3">           			
    		  <div class="input-group">
                <input class="form-control has-dark-background" name="subject" id="subject" placeholder="Subjek" type="text">
              </div>
			</div>
		     <div class="col-sm-3">
		     	<div class="input-group">
		     		<input class="form-control has-dark-background" name="isbn" id="isbn" placeholder="ISBN/ISSN" type="text">
		     	</div>
			 </div>
			 <div class="clearfix"></div>
		  </div> 
		  <div class="col-sm-2 submit_button"> 
		  		<input type="hidden" name="advsearch" value="1">
		   	     <input type="submit" name="search" value="Cari">
		   	  </form>
		   </div>
		   <div class="clearfix"></div>
		   <br>
		   <?php 
		   		//$_limitlatestbook_q = $dbs->query('SELECT setting_value FROM setting WHERE setting_name = \'opac_new_book_limit\'');
		   		//$_limitlatestbook_d = $_limitlatestbook_q->fetch_assoc();
				// query latest book
				$promoted = $dbs->query('SELECT * FROM biblio WHERE opac_hide = 0 AND collection_type = 0 AND promoted = 1 ORDER BY last_update DESC');
				if ($num_rows = $promoted->num_rows) :
				echo '<ul id="promoted_book">';
				while ($book = $promoted->fetch_assoc()) : 
					?>
				<li><a itemprop="name" property="name" href="./index.php?p=show_detail&amp;id=<?php echo $book['biblio_id'] ?>" title="<?php echo $book['title'] ?>"><img src="images/docs/<?php echo empty($book['image'])? 'book.png' : $book['image']; ?>"/></a></li>
			<?php 
				endwhile;
				echo '</ul>';
				endif;
			?>
	     </div>
     </div>
<!-- end banner -->
	<div class="grid_1">
     	<div class="container">
     		<div class="col-md-4">
                <div class="news">
                    <h1>Berita</h1>
                    <div class="section-content">
					<?php	// query top 4 news
				$topnews = $dbs->query('SELECT * FROM setneg_berita WHERE
					ispublish = 1 ORDER BY berita_update_date DESC LIMIT 5');
				if ($num_rows = $topnews->num_rows) :
					while ($news = $topnews->fetch_assoc()) : ?>
                        <article>
                            <figure class="date"><i class="fa fa-file-o"></i><?php echo $objUtility->formatTanggalIndonesia($news['berita_update_date']); ?></figure>
                            <h4 style="margin-bottom:5px !important;"><a href="index.php?p=news&id=<?php echo $news['berita_id']; ?>"><?php echo $news['berita_judul']; ?></a></h4>
                        </article>
				<?php endwhile;
					endif;
				?>
                    </div><!-- /.section-content -->
                    <a href="index.php?p=news" class="read-more">Semua Berita</a>
                </div><!-- /.news-small -->
            </div>
            <div class="col-md-8 grid_1_right">
            	<?php 
            		$about = $dbs->query('SELECT * FROM setneg_about_us WHERE ispublish = 1 LIMIT 1'); 
            		if ($num_rows = $about->num_rows) :
            			while ($a = $about->fetch_assoc()) :
				?>
              <h2><?php echo $a['about_us_judul']; ?></h2>
			  <p><?php echo $a['about_us_detail']; ?></p>
			<?php endwhile; endif; ?>
			  <div class="clearfix">&nbsp;</div>
			  <h2>Agenda</h2>
		      <div class="but_list">
		      	<?php 
            		$agenda = $dbs->query('SELECT * FROM setneg_agenda WHERE ispublish = 1 ORDER BY agenda_update_date DESC LIMIT 3'); 
            		if ($num_rows = $agenda->num_rows) :
            			while ($ag = $agenda->fetch_assoc()) :
							if($ag['agenda_tanggal_mulai'] == $ag['agenda_tanggal_selesai']){
								$tgl = date('d M Y', strtotime($ag['agenda_tanggal_mulai']));
							}else{
								if((date('m', strtotime($ag['agenda_tanggal_mulai'])) == date('m', strtotime($ag['agenda_tanggal_selesai']))) AND (date('Y', strtotime($ag['agenda_tanggal_mulai'])) == date('Y', strtotime($ag['agenda_tanggal_selesai'])))){
									$tgl = date('d', strtotime($ag['agenda_tanggal_mulai'])).' - '.date('d', strtotime($ag['agenda_tanggal_selesai'])).' '.date('M Y', strtotime($ag['agenda_tanggal_mulai']));
								}if((date('m', strtotime($ag['agenda_tanggal_mulai'])) != date('m', strtotime($ag['agenda_tanggal_selesai'])) OR (date('Y', strtotime($ag['agenda_tanggal_mulai'])) != date('Y', strtotime($ag['agenda_tanggal_selesai']))))){
									$tgl = date('d M Y', strtotime($ag['agenda_tanggal_mulai'])).' - '.date('d M Y', strtotime($ag['agenda_tanggal_selesai']));
								}
							}
				?>
			    <div class="events_box">
			    	<div class="event_left">
						<div class="event_left-item">
							<div class="icon_2"><i class="fa fa-calendar"></i><?php echo $tgl; ?></div>
							<div class="icon_2"><i class="fa fa-clock-o"></i><?php echo $ag['agenda_jam_mulai'].' - '.$ag['agenda_jam_selesai']; ?></div>
							<div class="icon_2"><i class="fa fa-location-arrow"></i><?php echo !empty($ag['agenda_lokasi'])? $ag['agenda_lokasi'] : '-' ?></div>
			    		</div>
			    	</div>
			    	<div class="event_right">
			    		  <h3><a href="index.php?p=agenda&id=<?php echo $ag['agenda_id']; ?>"><?php echo $ag['agenda_judul']; ?></a></h3>
						  <!-- <p><a href="#">Baca Selengkapnya</a></p> -->
		    	    </div>
		    	    <div class="clearfix"></div>
			   </div>
			   <?php endwhile; endif; ?>
		    </div>
		   </div>
      </div>
     </div>
	 <div class="grid_2">
	<div class="container">
	<div class="row">
		<div class="col-lg-6">
			<h2>E-book</h2>
			<?php $latestbook = $dbs->query('SELECT biblio_id, title, image FROM biblio WHERE
					promoted != 1 AND opac_hide = 0 AND collection_type = 1 ORDER BY last_update DESC LIMIT 10');
				if ($num_rows = $latestbook->num_rows) : 
				echo '<ul id="ebook">';
				while ($book = $latestbook->fetch_assoc()) : ?>
				<li><a itemprop="name" property="name" href="./index.php?p=show_detail&amp;id=<?php echo $book['biblio_id'] ?>" title="<?php echo $book['title'] ?>"><img src="images/docs/<?php echo empty($book['image'])? 'book.png' : $book['image']; ?>" /></a></li>
			<?php 
				endwhile;
				echo '</ul>';
				echo '<br><br>';
				echo '<a href="index.php?p=ebook">Lihat semua..</a>';
				endif;
			?>
		</div>
		<div class="col-lg-6">
			<h2>Local Repository</h2>
			 <?php $localrepo = $dbs->query('SELECT biblio_id, title, image FROM biblio WHERE
					promoted != 1 AND opac_hide = 0 AND collection_type = 2 ORDER BY last_update DESC LIMIT 10');
				if ($num_rows = $localrepo->num_rows) :
				echo '<ul id="local_repo">';
				while ($l_repo = $localrepo->fetch_assoc()) : ?>
				<li><a itemprop="name" property="name" href="./index.php?p=show_detail&amp;id=<?php echo $l_repo['biblio_id'] ?>" title="<?php echo $l_repo['title'] ?>"><img src="images/docs/<?php echo empty($l_repo['image'])? 'book.png' : $l_repo['image']; ?>" /></a></li>
			<?php 
				endwhile;
				echo '</ul>';
				echo '<br><br>';
				echo '<a href="index.php?p=localrepo">Lihat semua..</a>';
				endif;
			?>
		</div>
	</div>
	</div>
    </div>
	<script type="text/javascript">
$(window).load(function() {
	$("#promoted_book").flexisel({
		visibleItems: 8,
        animationSpeed: 1000,
        autoPlay: true,
        autoPlaySpeed: 3000,            
        pauseOnHover: true,
        enableResponsiveBreakpoints: true,
        responsiveBreakpoints: { 
            portrait: { 
                changePoint:480,
                visibleItems: 1
            }, 
            landscape: { 
                changePoint:640,
                visibleItems: 2
            },
            tablet: { 
                changePoint:768,
                visibleItems: 3
            }
        }
	});
	
	$("#ebook").flexisel({
		visibleItems: 5,
        animationSpeed: 1000,
        autoPlay: true,
        autoPlaySpeed: 3000,            
        pauseOnHover: true,
        enableResponsiveBreakpoints: true,
        responsiveBreakpoints: { 
            portrait: { 
                changePoint:480,
                visibleItems: 1
            }, 
            landscape: { 
                changePoint:640,
                visibleItems: 2
            },
            tablet: { 
                changePoint:768,
                visibleItems: 3
            }
        }
	});
	
	$("#local_repo").flexisel({
		visibleItems: 5,
        animationSpeed: 1000,
        autoPlay: true,
        autoPlaySpeed: 3000,            
        pauseOnHover: true,
        enableResponsiveBreakpoints: true,
        responsiveBreakpoints: { 
            portrait: { 
                changePoint:480,
                visibleItems: 1
            }, 
            landscape: { 
                changePoint:640,
                visibleItems: 2
            },
            tablet: { 
                changePoint:768,
                visibleItems: 3
            }
        }
	});
})
</script>
<?php } ?>