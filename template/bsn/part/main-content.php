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
					$desc = 'Menjelaskan mengenai tugas Perpustakaan Badan Standardisasi Nasional dalam melaksanakan pengelolaan perpustakaan di bidang administrasi perpustakaan dan pengembangan serta perawatan bahan pustaka';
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
					$desc = 'Menu ini memuat perkembangan kabar dan informasi terkini tentang Perpustakaan Badan Standardisasi Nasional, ditulis untuk disampaikan kepada para pengunjung dan masyarakat umum';
					break;
				case 'agenda':
					$curr_page = 'Agenda';
					$desc = 'Melalui menu ini, pengunjung dapat mengetahui informasi acara meliputi nama acara, deskripsi acara, tanggal, waktu dan lokasi acara yang akan diselenggarakan oleh Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'article':
					$curr_page = 'Artikel';
					$desc = 'Menu Artikel di Perpustakaan Badan Standardisasi Nasional memuat tulisan/artikel yang bisa dibaca oleh umum. Menu ini juga dilengkapi dengan form pencarian yang diharapkan dapat membantu pengunjung dalam mencari artikel';
					break;
				case 'contact':
					$curr_page = 'Kontak';
					$desc = '';
					break;
				case 'organisasi':
					$curr_page = 'Struktur Organisasi';
					$desc = 'Struktur organisasi memuat informasi susunan organisasi Perpustakaan Badan Standardisasi Nasional berupa foto profil, jabatan, nama, nomor induk pegawai, tempat tanggal lahir dan golongan jabatan';
					break;
				case 'keanggotaan':
					$curr_page = 'Keanggotaan';
					$desc = 'Dalam menu ini disampaikan informasi keanggotaan meliputi deskripsi keanggotaan, syarat pendaftaran, sanksi, prosedur peminjaman, koleksi yang tidak dapat dipinjam dan peraturan bagi pengunjung Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'lain':
					$curr_page = 'Peraturan Lain';
					$desc = 'Menu ini memuat peraturan-peraturan lain yang berhubungan dengan Perpustakaan Badan Standardisasi Nasional baik yang tercantum dalam Peraturan Menteri, Undang-undang maupun Standar Nasional Perpustakaan';
					break;
				case 'video':
					$curr_page = 'Video';
					$desc = 'Pada menu ini berisi daftar data-data video mengenai Perpustakaan Badan Standardisasi Nasional dapat dilihat dan diputar oleh pengunjung dengan cara klik tombol Play pada setiap video';
					break;
				case 'photo':
					$curr_page = 'Photo';
					$desc = 'Pada menu ini berisi daftar data-data photo mengenai Perpustakaan Badan Standardisasi Nasional dapat dilihat dan dilihat oleh pengunjung dengan cara klik tombol View pada setiap photo';
					break;
				case 'libinfo':
					$curr_page = 'Informasi & Kontak';
					$desc = 'Dalam menu ini disediakan informasi kontak Perpustakaan Badan Standardisasi Nasional yang dapat dihubungi meliputi alamat, nomor telepon, nomor fax, email dan jam layanan ';
					break;
				case 'book':
					$curr_page = 'Buku';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian buku dan mendapatkan informasi detail terkait daftar koleksi buku yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'ebook':
					$curr_page = 'E-Book';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian ebook dan mendapatkan informasi detail terkait daftar koleksi ebook yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'localrepo':
					$curr_page = 'Repositori Institusi';
					$desc = 'Menu ini berisi koleksi yang diterbitkan oleh Badan Standardisasi Nasional. Koleksi tersebut diantaranya adalah buku, majalah, dan prosiding. Selain itu, dalam menu ini juga terdapat navigasi untuk Jurnal standarisasi dan Standar Nasional Indonesia.';
					break;
				case 'repobuku':
					$curr_page = 'Buku - Repositori Institusi';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian repositor institusi / local content dan mendapatkan informasi detail terkait daftar koleksi repositori institusi / local content berupa buku yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'repomajalah':
					$curr_page = 'Majalah - Repositori Institusi';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian repositor institusi / local content dan mendapatkan informasi detail terkait daftar koleksi repositori institusi / local content berupa majalah yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'repoprosiding':
					$curr_page = 'Prosiding - Repositori Institusi';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses fasilitas pencarian prosiding / materi seminar dan mendapatkan informasi detail terkait daftar koleksi prosiding / materi seminar yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'help':
					$curr_page = 'FAQ';
					$desc = __('Dalam menu ini berisi daftar pertanyaan yang sering ditanyakan (Frequently Asked Question) disertai dengan jawabannya yang akan membantu pengunjung ketika memiliki pertanyaan yang sama dengan pengunjung lain');
					break;
				case 'member':
					$curr_page = $is_member_login? 'Hai, '.$_SESSION['m_name'] : __('Library Member Login');
					//$desc = $is_member_login? __('Welcome to Member\'s Area where you can view your current loan information and view your membership status.') : __('Please insert your member ID and password given by library system administrator. If you are library\'s member and don\'t have a password yet, please contact library staff.');
					$desc = $is_member_login? __('Welcome to Member\'s Area where you can view your current loan information and view your membership status.') : __('Laman login ini hanya diperuntukkan bagi pengguna Perpustakaan BSN yang telah terdaftar sebagai anggota yaitu pegawai di lingkungan Badan Standardisasi Nasional. Demi keamanan informasi, jaga privasi akun Anda dan lakukan penggantian password secara rutin. Silakan masukkan username dan password Anda.');
					break;
				case 'login':
					$curr_page = 'Login Pustakawan';
					$desc = 'Masukan username serta password untuk masuk sebagai ADMINISTRATOR. Di dalam halaman Administrator, Anda memiliki hak akses penuh terhadap aplikasi Perpustakaan Badan Standardisasi Nasional.';
					break;
				case 'show_detail':
					$curr_page = 'Detail Pencarian';
					$desc = 'Rincian Informasi Detail Hasil Pencarian';
					break;
				case 'usulbuku':
					$curr_page = 'Usul Buku';
					$desc = 'Masukan judul buku yang ingin anda usulkan pada kolom yang tersedia dan tekan tombol Submit jika sudah selesai';
					break;
				case 'layanan':
					$curr_page = 'Layanan';
					$desc = 'Memuat daftar layanan yang ada di Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'maklumat':
					$curr_page = 'Maklumat';
					$desc = 'Memuat maklumat yang ada di Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'profil':
					$curr_page = 'Profil Perpustakaan BSN';
					$desc = 'Memuat profil dari Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'profilperpustakaan':
					$curr_page = 'Profil Perpustakaan BSN';
					$desc = 'Memuat profil dari Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'persyaratanlayanan':
					$curr_page = 'Persyaratan Layanan';
					$desc = 'Memuat informasi persyaratan layanan yang ada di Badan Standardisasi Nasional';
					break;
				case 'prosedurlayanan':
					$curr_page = 'Prosedur Layanan';
					$desc = 'Memuat informasi prosedur layanan yang ada di Badan Standardisasi Nasional';
					break;
				case 'produklayanan':
					$curr_page = 'Produk Layanan';
					$desc = 'Memuat informasi produk layanan yang ada di Badan Standardisasi Nasional';
					break;
				case 'waktulayanan':
					$curr_page = 'Waktu Layanan';
					$desc = 'Memuat informasi waktu layanan yang ada di Badan Standardisasi Nasional';
					break;
				case 'biayalayanan':
					$curr_page = 'Biaya Layanan';
					$desc = 'Memuat informasi biaya layanan yang ada di Badan Standardisasi Nasional';
					break;
				case 'pengaduanlayanan':
					$curr_page = 'Pengelolaan Pengaduan';
					$desc = 'Memuat informasi terkait pengelolaan pengaduan yang ada di Badan Standardisasi Nasional';
					break;
				case 'maklumatlayanan':
					$curr_page = 'Maklumat Layanan';
					$desc = 'Memuat informasi maklumat layanan yang ada di Badan Standardisasi Nasional';
					break;
				case 'surveikepuasan':
					$curr_page = 'Survei Kepuasan Pengguna';
					$desc = 'Memuat form survei tingkat kepuasan pengguna terhadap layanan yang ada di Badan Standardisasi Nasional';
					break;
				case 'repopublikasilain':
					$curr_page = 'Repositori Publikasi Lain';
					$desc = 'Di dalam menu ini pengunjung diberikan kemudahan untuk mengakses repositori publikasi lain dan mendapatkan informasi detail terkait daftar koleksi repositori publikasi lain yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'repobsnweekly':
					$curr_page = 'Repositori BSN Weekly';
					$desc = 'Di dalam menu ini pengunjung akan mendapatkan informasi detail terkait koleksi Repositori BSN Weekly yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'repolaporankinerja':
					$curr_page = 'Repositori Laporan Kinerja / Laporan Tahunan';
					$desc = 'Di dalam menu ini pengunjung akan mendapatkan informasi detail terkait koleksi laporan kinerja / laporan tahunan yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'repolaporanpenelitian':
					$curr_page = 'Repositori Laporan Penelitian / Kajian';
					$desc = 'Di dalam menu ini pengunjung akan mendapatkan informasi detail terkait koleksi laporan penelitian / kajian yang dimiliki Perpustakaan Badan Standardisasi Nasional';
					break;
				case 'reposkripsi':
					$curr_page = 'Repositori Skripsi / Tesis / Disertasi';
					$desc = 'Di dalam menu ini pengunjung akan mendapatkan informasi detail terkait koleksi Skripsi / Tesis / Disertasi yang dimiliki Perpustakaan Badan Standardisasi Nasional';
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
			<p class="description"><?php echo $desc; ?></p>
			<div class="breadcrumb1">
				<ul>
					<li class="icon6"><a href="index.php">Beranda</a></li>
                	<li class="current-page"><?php echo $curr_page; ?></li>
            	</ul>
        	</div>
  		</div>
  	</div>
  	<?php if(isset($_GET['search']) || (isset($_GET['p']) && $_GET['p'] == 'show_detail')) {
		 $csrf = new CSRF_Protect();
		  ?>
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
			 		<div class="clearfix"><?php $csrf->echoInputField(); ?></div>
		  		</div> 
		  		<div class="col-sm-2 submit_button">
		  			<input type="hidden" name="advsearch" value="1">
		   	     	<input type="submit" name="search" value="Cari">
		   		</div>
	     	</form>
		   	<div class="clearfix"></div><br>
		</div>
	</div>   
  	<?php } ?>
  	<div class="container">
  		<?php echo trim($main_content); ?>
  	</div>
	<?php }else{ ?>
	<!-- Tempat lagi di temporary -->
	<!-- banner -->
	<div class="container">
		<div class="banner">
			<!-- banner Slider starts Here -->
			<script src="<?php echo $sysconf['template']['dir'].'/'.$sysconf['template']['theme']; ?>/js/responsiveslides.min.js"></script>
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
				
				$('.caption').fitText(6.8);
			});
	  		</script>
			<!--//End-slider-script -->
			<div id="top" class="callbacks_container">
				<ul class="rslides" id="slider3">
				<?php // query latest book
				$banner = $dbs->query('SELECT * FROM setneg_banner WHERE ispublish = 1 ORDER BY banner_create_date DESC');
				if ($num_rows = $banner->num_rows) :
					while ($b = $banner->fetch_assoc()) : 
					?>
					<li><?php echo !empty($b['banner_link'])? '<a href="index.php?'.$b['banner_link'].'">' : ''; ?>
						<img src="<?php echo './images/banner/'.$b['banner_file'];?>">
						<p class="caption">
							<span class="caption_title"><?php echo $b['banner_judul']; ?></span><br/>
							<?php echo $b['banner_sub_judul']; ?>
						</p>
						<?php echo !empty($b['banner_link'])? '</a>' : ''; ?>
					</li>
					<?php endwhile;endif; ?>
				</ul>
			</div>
		</div>
	</div>
	<div class="details">
		<div class="container">
		<?php $csrf = new CSRF_Protect(); ?>
       		<form method="get" action="index.php">
       			<div class="row">
       				<div class="col-sm-12">
       					<center>
       						<h3 style="color:white;">LibriStania: Informasi apa yang Anda butuhkan hari ini?</h3>
       					</center>
       					<div class="input-group">
       						<input class="form-control has-dark-background" name="title" id="title" placeholder="Masukan kata kunci" type="text" style="border-radius: 5px;">
       					</div>
       					<input type="hidden" name="advsearch" value="1">
       					<input type="hidden" name="search" value="Cari">
       					<div class="clearfix"><?php $csrf->echoInputField(); ?></div>
       				</div>
       			</div>
		 		<!-- <div class="col-sm-10">   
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
			 		<div class="clearfix"><?php // $csrf->echoInputField(); ?></div>
		  		</div> 
		  		<div class="col-sm-2 submit_button"> 
		  			<input type="hidden" name="advsearch" value="1">
		   	     	<input type="submit" name="search" value="Cari">
	   			</div> -->
		   	</form>
			<div class="clearfix"></div><br>
			<ul id="promoted_book">
			<?php 
			// query top 10 books most borrowed previous month
				$books = $dbs->query('SELECT biblio_id, title, image FROM biblio WHERE promoted = 1 AND opac_hide = 0 AND collection_type = 0 ORDER BY last_update DESC LIMIT 10');
			if ($num_rows = $books->num_rows) :
			while ($book = $books->fetch_assoc()) : ?>
				<?php 
				$file = isset($book['image'])? $book['image'] : 'book.png';
				if ($sysconf['tg']['type'] == 'minigalnano') {
					$cover = 'lib/minigalnano/createthumb.php?filename='.base64_encode($sysconf['tg']['relative_url'].'images/docs/'.urlencode($file)).'&amp;width=137';
				}else{
					$cover = 'images/docs/'.$file;
				}
				?>
				<li><a itemprop="name" property="name" href="./index.php?p=show_detail&amp;id=<?php echo $book['biblio_id'] ?>" title="<?php echo $book['title'] ?>"><img src="<?php echo $cover; ?>"/></a></li>
			<?php endwhile; endif; ?>
			</ul>
		</div>
	</div>
	<!-- end banner -->

	<div class="grid_1">
     	<div class="container">
     		<!-- Welcome message -->
     		<div class="col-md-9 pull-right">
     			<div class="grid_1_right">
     				<?php 
		            $about = $dbs->query('SELECT * FROM setneg_about_us WHERE ispublish = 1 LIMIT 1'); 
		            if ($num_rows = $about->num_rows) :
		            	while ($a = $about->fetch_assoc()) :?>
		            	<h2><?php echo $a['about_us_judul']; ?></h2>
					  	<p><?php echo $a['about_us_detail']; ?></p>
					<?php endwhile; endif; ?>
					<div class="clearfix">&nbsp;</div>
     			</div>
     			<div class="grid_1_right">
     				<div class="news">
	                	<h2>Berita</h2>
	                    <div class="section-content">
						<?php	// query top 4 news
						$topnews = $dbs->query('SELECT * FROM setneg_berita WHERE ispublish = 1 ORDER BY berita_update_date DESC LIMIT 5');
						if ($num_rows = $topnews->num_rows) :
							while ($news = $topnews->fetch_assoc()) : ?>
	                        <article class="row">
	                            <figure class="date col-md-12"><i class="fa fa-calendar"></i><?php echo $objUtility->formatTanggalIndonesia($news['berita_update_date']); ?></figure>
	                        	<div class="col-md-3">
	                        		<div class="news-image">
	                        			<a class="link-color" href="index.php?p=news&id=<?php echo $news['berita_id']; ?>"><img class="img-thumbnail" src="<?php echo empty($news['sampul_berita']) ? './images/no-cover.png': './images/news/'.$news['sampul_berita']; ?>"></a>
		                        	</div>
	                        	</div>
	                        	<div class="col-md-9">
		                            <div class="news-title">
		                            	<a class="link-color" href="index.php?p=news&id=<?php echo $news['berita_id']; ?>"><?php echo $news['berita_judul']; ?></a>
		                            </div>
		                            <div class="news-excerpt">
		                            	<p>	                            
		                            	<?=$news['berita_sinopsis']?>
		                            	<span><a href="index.php?p=news&id=<?php echo $news['berita_id']; ?>">Selengkapnya...</a></span>
		                            	</p>
		                            </div>
	                        	</div>
	                        </article>
						<?php endwhile;endif; ?>
	                    </div><!-- /.section-content -->
	                    <a href="index.php?p=news" class="read-more">Semua Berita</a>
	                </div><!-- /.news-small -->
     			</div>
     		</div>
		   	<!-- Left side bar -->
     		<div class="col-md-3 grid_1_right pull-right">
                <!-- Agenda -->
				<div class="agenda">
				  	<h2>AGENDA</h2>
			      	<div class="but_list">
			      	<?php $agenda = $dbs->query('SELECT * FROM setneg_agenda WHERE ispublish = 1 ORDER BY agenda_update_date DESC LIMIT 5'); 
			      		if ($num_rows = $agenda->num_rows) :
	            			while ($ag = $agenda->fetch_assoc()) :
								if($ag['agenda_tanggal_mulai'] == $ag['agenda_tanggal_selesai']){
									$tgl = date('d M Y', strtotime($ag['agenda_tanggal_mulai']));
								} else {
									if((date('m', strtotime($ag['agenda_tanggal_mulai'])) == date('m', strtotime($ag['agenda_tanggal_selesai']))) AND (date('Y', strtotime($ag['agenda_tanggal_mulai'])) == date('Y', strtotime($ag['agenda_tanggal_selesai'])))) {
										$tgl = date('d', strtotime($ag['agenda_tanggal_mulai'])).' - '.date('d', strtotime($ag['agenda_tanggal_selesai'])).' '.date('M Y', strtotime($ag['agenda_tanggal_mulai']));
									}
									if((date('m', strtotime($ag['agenda_tanggal_mulai'])) != date('m', strtotime($ag['agenda_tanggal_selesai'])) OR (date('Y', strtotime($ag['agenda_tanggal_mulai'])) != date('Y', strtotime($ag['agenda_tanggal_selesai']))))) {
										$tgl = date('d M Y', strtotime($ag['agenda_tanggal_mulai'])).' - '.date('d M Y', strtotime($ag['agenda_tanggal_selesai']));
									}
								} ?>
					    <div class="events_box">
					    	<div class="event-title">
					    		<a href="index.php?p=agenda&id=<?php echo $ag['agenda_id']; ?>"><?php echo $ag['agenda_judul']; ?></a>
					    	</div>
					    	<div class="event-meta">
					    		<div class="event_left-item">
									<div class="icon_2"><i class="fa fa-calendar"></i><?php echo $tgl; ?></div>
									<div class="icon_2"><i class="fa fa-clock-o"></i><?php echo $ag['agenda_jam_mulai'].' - '.$ag['agenda_jam_selesai']; ?></div>
									<div class="icon_2"><i class="fa fa-map-marker"></i><?php echo !empty($ag['agenda_lokasi'])? $ag['agenda_lokasi'] : '-' ?></div>
					    		</div>
					    	</div><hr>
					   	</div>
				   		<?php endwhile; endif; ?>
			    	</div>
                    <a href="index.php?p=agenda" class="read-more">Semua Agenda</a>
		    	    <div class="clearfix"></div>
		    	</div>
            </div>
      	</div>
    </div>
	<div class="grid_2">
		<div class="container">
			<div class="row">
			<?php if(utility::isMemberLogin()){ ?>
				<div class="col-lg-6">
					<h3>E-book</h3>
					<ul id="ebook">
					<?php $latestbook = $dbs->query('SELECT biblio_id, title, image FROM biblio WHERE promoted != 1 AND opac_hide = 0 AND collection_type = 1 ORDER BY last_update DESC LIMIT 10');
					if ($num_rows = $latestbook->num_rows) : 
						while ($book = $latestbook->fetch_assoc()) : ?>
							<?php 
							$file = isset($book['image'])? $book['image'] : 'book.png';
							if ($sysconf['tg']['type'] == 'minigalnano') {
								$cover = 'lib/minigalnano/createthumb.php?filename='.base64_encode($sysconf['tg']['relative_url'].'images/docs/'.urlencode($file)).'&amp;width=137';
							}else{
								$cover = 'images/docs/'.$file;
							}
							?>
						<li><a itemprop="name" property="name" href="./index.php?p=show_detail&amp;id=<?php echo $book['biblio_id'] ?>" title="<?php echo $book['title'] ?>"><img src="<?php echo $cover; ?>" /></a></li>
						<?php endwhile;endif?>
					</ul><br><br>
					<a href="index.php?p=ebook">Lihat semua..</a>
				</div>
				<?php } else {?>
				<div class="col-lg-6">
					<h3>E-book</h3>
					<ul id="ebook">
					<?php $latestbook = $dbs->query('SELECT biblio_id, title, image FROM biblio WHERE promoted = 1 AND opac_hide = 0 AND collection_type = 1 ORDER BY last_update DESC LIMIT 10');
					if ($num_rows = $latestbook->num_rows) : 
						while ($book = $latestbook->fetch_assoc()) : ?>
							<?php 
							$file = isset($book['image'])? $book['image'] : 'book.png';
							if ($sysconf['tg']['type'] == 'minigalnano') {
								$cover = 'lib/minigalnano/createthumb.php?filename='.base64_encode($sysconf['tg']['relative_url'].'images/docs/'.urlencode($file)).'&amp;width=137';
							}else{
								$cover = 'images/docs/'.$file;
							}
							?>
						<li><a itemprop="name" property="name" href="./index.php?p=member"><img src="<?php echo $cover; ?>" /></a></li>
					<?php endwhile; endif; ?>
					</ul><br><br>
					<a href="index.php?p=member">Lihat semua..</a>
				</div>
				<?php } ?>
				<div class="col-lg-6">
					<h3>Repositori Institusi</h3>
					<ul id="local_repo">
					<?php $localrepo = $dbs->query('SELECT biblio_id, title, image FROM biblio WHERE opac_hide = 0 AND collection_type BETWEEN 2 AND 4 ORDER BY last_update DESC LIMIT 10');
					if ($num_rows = $localrepo->num_rows) :
						while ($l_repo = $localrepo->fetch_assoc()) : ?>
							<?php 
							$file = isset($l_repo['image'])? $l_repo['image'] : 'book.png';
							if ($sysconf['tg']['type'] == 'minigalnano') {
								$cover = 'lib/minigalnano/createthumb.php?filename='.base64_encode($sysconf['tg']['relative_url'].'images/docs/'.urlencode($file)).'&amp;width=137';
							}else{
								$cover = 'images/docs/'.$file;
							}
							?>
						<li><a itemprop="name" property="name" href="./index.php?p=show_detail&amp;id=<?php echo $l_repo['biblio_id'] ?>" title="<?php echo $l_repo['title'] ?>"><img src="<?php echo $cover; ?>" /></a></li>
					<?php endwhile; endif;?> 
					</ul><br><br>
					<a href="index.php?p=localrepo">Lihat semua..</a>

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