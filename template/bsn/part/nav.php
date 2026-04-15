<div style="width: 100%;height: 20px;background-color: #019343;"></div>
<nav class="navbar navbar-default" role="navigation">
	<div class="container" style="margin-top:10px;">
		<div class="navbar-header">
			<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
				<span class="sr-only">Toggle navigation</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			<a class="navbar-brand" href="<?php echo 'index.php'?>"><img class="img-responsive" src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/logo-perpus.png">
			</a>
		</div>
		<div>
			<div style="margin-top: 10px; margin-bottom: 5px;display: inline-block;">
				<span><img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/phone_icon.png" style="width: 14px;">&nbsp;&nbsp;+6221 39117300</span>
				<span>&nbsp;&nbsp;|&nbsp;&nbsp;</span>
				<span><a href="<?php echo 'index.php?p=libinfo'?>" target="_blank" style="color: black;"><img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/location_icon.png" style="width: 10px;">&nbsp;&nbsp;Lokasi</a></span>
				<span>&nbsp;&nbsp;|&nbsp;&nbsp;</span>
				<span><a href="<?php echo 'index.php?p=help'?>" target="_blank" style="color: black;"><img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/faq_icon.png" style="width: 14px;">&nbsp;&nbsp;FAQ</a></span>
				<span>&nbsp;&nbsp;|&nbsp;&nbsp;</span>
				<?php if(utility::isMemberLogin()){ ?>
					<span><a href="<?php echo 'index.php?p=member'?>" style="color: black;"><img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/logo_user.png" style="width: 11px;">&nbsp;&nbsp;Profil</a></span>
					<span>&nbsp;&nbsp;|&nbsp;&nbsp;</span>
					<span><a href="<?php echo 'index.php?p=member&logout=1'?>" style="color: red;font-weight: bold;"><img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/login_icon.png" style="width: 11px;">&nbsp;&nbsp;Logout</a></span>
				<?php }else{ ?>
					<span><a href="<?php echo 'index.php?p=member'?>" style="color: black;"><img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/login_icon.png" style="width: 11px;">&nbsp;&nbsp;Login Anggota</a></span>
				<?php } ?>
			</div>
			<div class="image_section"><img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/logo.png" style="float: right; margin-top: -35px;"></div>
			<hr style="margin-top: 5px;margin-bottom: 5px;">
			<div class="navbar-collapse collapse" id="bs-example-navbar-collapse-1" >
				<ul class="nav navbar-nav" style="float:none;">
					<li class="dropdown"><a href="<?php echo 'index.php'?>" style="color: black;">Beranda</a></li>
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color: black;">Pelayanan<span class="caret" style="display: inline-block;"></span></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="<?php echo 'index.php?p=profilperpustakaan'?>">Profil Perpustakaan BSN</a></li>
							<li><a href="<?php echo 'index.php?p=persyaratanlayanan'?>">Persyaratan Layanan</a></li>
							<li><a href="<?php echo 'index.php?p=prosedurlayanan'?>">Prosedur Layanan</a></li>
							<li><a href="<?php echo 'index.php?p=produklayanan'?>">Produk Layanan</a></li>
							<li><a href="<?php echo 'index.php?p=waktulayanan'?>">Waktu Layanan</a></li>
							<li><a href="<?php echo 'index.php?p=biayalayanan'?>">Biaya Layanan</a></li>
							<li><a href="<?php echo 'index.php?p=pengaduanlayanan'?>">Pengelolaan Pengaduan</a></li>
							<li><a href="<?php echo 'index.php?p=maklumatlayanan'?>">Maklumat Layanan</a></li>
							<li><a href="<?php echo 'index.php?p=surveikepuasan'?>">Survei Kepuasan Pengguna</a></li>
						</ul>
					</li>
					<!-- Koleksi -->
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color: black;">Koleksi<span class="caret" style="display: inline-block;"></span></a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo 'index.php?p=book'?>">Katalog Perpustakaan BSN</a></li>
							<li><a href="<?php echo 'index.php?p=localrepo'?>">Repositori BSN</a></li>
							<li><a href="<?php echo 'index.php?p=ebook'?>">Koleksi Ebook</a></li>
						</ul>
					</li>
					<!-- Berita -->
					<li><a href="<?php echo 'index.php?p=news'?>" style="color: black;">Berita</a></li>
					<!-- Agenda -->
					<li><a href="<?php echo 'index.php?p=agenda'?>" style="color: black;">Agenda</a></li>
					<!-- Galeri -->
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color: black;">Galeri<span class="caret" style="display: inline-block;"></span></a>
						<ul class="dropdown-menu" role="menu">
							<li><a href="<?php echo 'index.php?p=photo'?>">Photo</a></li>
							<li><a href="<?php echo 'index.php?p=video'?>">Video</a></li>
						</ul>
					</li>
					<!-- Usul buku -->
					<li><a href="<?php echo 'index.php?p=usulbuku'?>" style="color: black;">Usul Buku</a></li>
					<!-- Kontak -->
					<li class="last"><a href="<?php echo 'index.php?p=libinfo'?>" style="color: black;">Kontak</a></li>
				</ul>
			</div>
		</div>
		<!--/.navbar-header-->
		<!-- <div class="navbar-collapse collapse" id="bs-example-navbar-collapse-1" style="height: 1px;">
			<ul class="nav navbar-nav">
				<li class="dropdown">
					<a href="<?php echo 'index.php?p=help'?>"><i class="fa fa-question"></i><span>FAQ</span></a>
				</li>
				<?php if(utility::isMemberLogin()){ ?>
					<li class="dropdown">
						<a class="dropdown-toggle" data-toggle="dropdown"href="#"><i class="fa fa-user"></i>
							<p title="Jumlah buku dalam keranjang" class="basket label label-warning" style="vertical-align: text-top;"><?php echo empty(count($_SESSION['m_mark_biblio']))?'':count($_SESSION['m_mark_biblio']); ?></p>
							<span><?php echo __('Member Area'); ?></span>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo 'index.php?p=member'?>">Profil Saya</a></li>
							<li><a href="<?php echo 'index.php?p=kotaksaran'?>">Kotak Saran</a></li>
							<li><a href="<?php echo 'index.php?p=member'?>#basket">Keranjang <span title="Jumlah buku dalam keranjang" class="basket label label-warning"><?php echo empty(count($_SESSION['m_mark_biblio']))?'':count($_SESSION['m_mark_biblio']); ?></span></a></li>
							<li><a href="<?php echo 'index.php?p=member&logout=1'?>">Logout</a></li>
						</ul>
					</li>
				<?php }else{ ?>
					<li class="dropdown">
						<a href="<?php echo 'index.php?p=member'?>"><i class="fa fa-user"></i><span>Login</span></a>
					</li>
				<?php } ?>
			</ul>
		</div> -->
	</div>
	<!--/.navbar-collapse-->
</nav>