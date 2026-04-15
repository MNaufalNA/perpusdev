<?php
/**
 * Template for visitor counter
 * Visitor counter for member and non member
 * @parameter   member
 * @id          nip
 *
 * Copyright (C) 2017 Oky Desi Aneka (okyaneka@gmail.com)
 * Create by Oky Desi Aneka (okyaneka@gmail.com)
 * 
 * For BSN Template with Slims 8 (Akasia) 
 * 
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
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
 */

$current_template_dir = $sysconf['template']['dir'].'/'.$sysconf['template']['theme'];
$main_template_path = $sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/login_template.inc.php';
?>
<div id="visitor">
  <!--header-->
  <div id="header">
    <div style="width:750px; height:80px; margin: 0 auto; overflow:hidden; position:relative">
      <div id="logo" style="height:44px; margin-top:14px;float:left; margin-left:12px; position:absolute">
        <img src="<?= $current_template_dir ?>/images/logo_putih.png"/> 
      </div>
      <div id="caption" style="height:44px; margin-top:20px;float:left; margin-left:130px; position:absolute">Silakan mengisi buku tamu...</div>
      <div id="backbutton" style="height:44px; width:44px; margin-top:15px; float:left; position:absolute;" class=""> 
        <span class="glyphicon glyphicon-circle-arrow-left"></span> 
      </div>
      <div id="pagecaption" style="height:44px; margin-top:20px;float:left; margin-left:130px; position:absolute">
      </div>
    </div>
  </div>
  <!-- Container -->
  <div class="container">
    <!-- Button -->
    <div id="button-home" class="wrapper">
      <div class="button bg-member check-in"><p><span class="glyphicon glyphicon-log-in"></span>Check In</p></div>
      <div class="button bg-non-member check-out"><p><span class="glyphicon glyphicon-log-out"></span>Check Out</p></div>
    </div>
    <!-- Button-->
    <div id="button-checkin" class="wrapper">
      <div class="button bg-member member"> <p> <span class="glyphicon glyphicon-user"></span>Member</p></div>
      <div class="button bg-non-member non-member"> <p> <span class="glyphicon glyphicon-user"></span>Non Member</p></div>
    </div>
	<!-- Button-->
    <div id="button-nonmember" class="wrapper">
	  <p style="text-align:center; font-size:150%; font-family:verdana; color:black;">Apakah pernah berkunjung sebelumnya?</p>
      <div class="button bg-member  non-member-new"> <p> <span class="glyphicon glyphicon-ok"></span>YA</p></div>
      <div class="button bg-non-member non-member-old"> <p> <span class="glyphicon glyphicon-remove"></span>TIDAK</p></div>
    </div>
    <!-- Member check in form -->
    <div id="member" class="wrapper">
      <div class="check-in col-md-12">
        <form class="form-horizontal" id="member" method="post" action="index.php?p=visitor">
          <div class="col-xs-8 col-xs-offset-2"> 
            <!-- Icon -->
            <div class="form-group text-center">
              <span class="user-icon bg-non-member"><i class="glyphicon glyphicon-user"></i></span>
            </div>
            <!-- NIP -->    
            <div class="form-group">
              <label for="nip" class="col-md-4 control-label">NIP <span style="color: red">*</span></label>
              <div class="col-md-8">
                <input type="text" name="nip" class="form-control" id="nip" placeholder="NIP">
              </div>
            </div>
            <!-- Keperluan --> 
            <div id="keperluan" class="form-group">
              <label for="keperluan" class="col-md-4 control-label">Keperluan <span style="color: red">*</span></label>
              <div class="col-md-8">
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Konsultasi">Konsultasi
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Baca buku">Baca buku
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Pinjam buku">Pinjam buku
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Baca standard">Baca dokumen standar
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Pembelian standard">Pembelian dokumen standar
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" value="Lainnya">
                    <input id="lainnya" type="text" name="keperluan[]" placeholder="Lainnya" disabled="disabled">
                  </label>
                </div>
              </div>
            </div>
            <!-- Submit -->
            <div class="form-group text-center">
              <button type="submit" class="btn btn-primary btn-lg" disabled="disabled">Submit</button>
            </div>
              <span style="color: red; opacity: 0.8">* Required</span>
          </div>
        </form>
      </div>
    </div>
    <!-- Non member form check in -->
    <div id="non-member-new" class="wrapper">
      <div class="check-in col-md-12" >
		
        <form class="form" id="non-member-yes" method="post" action="index.php?p=visitor">
          <div class="col-xs-12"> 
			<!-- Email / Nomor Telepon -->    
            <div class="form-group">
                <label for="emailhp" class="control-label">Email / Nomor Telepon <span style="color: red">*</span></label>
                <input type="text" name="emailhp" class="form-control" id="emailhp" placeholder="Masukkan email atau nomor telepon Anda">
            </div>
            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-lg col-xs-12">Cari</button>
            <button type="button" class="button non-member-old-found" style="display: none;"></button>
          </div>
          
        </form>
      </div>
	  <div class="check-in col-md-12" style="display:none">
		
        <form class="form" id="non-member" method="post" action="index.php?p=visitor">
          <div class="col-xs-6"> 
			<!-- Nama -->    
            <div class="form-group">
                <label for="nama" class="control-label">Nama <span style="color: red">*</span></label>
                <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama" disabled>
            </div>
            <!-- Institusi -->    
            <div class="form-group">
                <label for="institusi" class="control-label">Institusi <span style="color: red">*</span></label>
                <input type="text" name="institusi" class="form-control" id="institusi" placeholder="Institusi" disabled>
            </div>
            <!-- Keperluan --> 
            <div id="keperluan" class="form-group">
                <label for="keperluan" class="control-label">Keperluan <span style="color: red">*</span></label>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Konsultasi">Konsultasi
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Baca buku">Baca buku
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Baca standard">Baca dokumen standar
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Pembelian standard">Pembelian dokumen standar
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" value="Lain-lain">
                    <input id="lain-lain" type="text" name="keperluan[]" placeholder="Lainnya" disabled="disabled">
                  </label>
                </div>
            </div>
            <!-- Jenis Kelamin -->   
            <div class="form-group">
                <label for="jenis-kelamin" class="control-label">Jenis Kelamin <span style="color: red">*</span></label>
                <div class="radio" disabled>
                  <label>
                    <input type="radio" name="jenis-kelamin" id="jk-lk" value="1" disabled>Laki-laki
                  </label>
                </div>
                <div class="radio">
                  <label>
                    <input type="radio" name="jenis-kelamin" value="0" id="jk-pr" disabled>Perempuan
                  </label>
                </div>
            </div>
            <br>
            <span style="color: red; opacity: 0.8">* Required</span>
          </div>
          <div class="col-xs-6">
            <?php
              $kelompok_options = array(
                'Umum',
                'Mastan',
                'UMKM',
                'Agen',
                'Pemerintah Pusat',
                'Pemerintah Daerah',
                'Lembaga Negara',
                'Lembaga Penelitian',
                'Lembaga Pendidikan',
                'Guru',
                'Pelajar',
                'Dosen',
                'Mahasiswa',
                'LPK',
              );
            ?>
            <!-- Kelompok Pengguna -->
            <div class="form-group">
                <label for="kelompok" class="control-label">Kelompok Pengguna <span style="color: red">*</span></label>
                <select id="kelompok" name="kelompok" class="form-control" disabled>
                  <!-- <option value="Pelaku Usaha">Pelaku Usaha</option>
                  <option value="Ahli">Ahli</option>
                  <option value="Pemerintah">Pemerintah</option>
                  <option value="Mahasiswa">Mahasiswa</option>
                  <option value="Pelajar">Pelajar</option>
                  <option value="MASTAN">MASTAN</option>
                  <option value="LPK">LPK</option>
                  <option value="Lain-lain">Lain-lain</option> -->
                  <?php foreach ($kelompok_options as $option) {?>
                    <option value="<?php echo $option; ?>"><?php echo $option; ?></option>
                  <?php } ?>
                </select>
            </div>
            <!-- Nomor HP -->
            <div class="form-group">
                <label for="no-hp" class="control-label">Nomor Telepon <span style="color: red">*</span></label>
                <input id="no-hp" type="text" name="no-hp" class="form-control" placeholder="Nomor Telepon">
            </div>
            <!-- Email -->
            <div class="form-group">
                <label for="email" class="control-label">Email <span style="color: red">*</span></label>
                <input id="email" type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <!-- Pendidikan Terakhir -->
            <div class="form-group">
                <label for="pendidikan" class="control-label">Pendidikan Terakhir <span style="color: red">*</span></label>
                <select id="pendidikan" name="pendidikan" class="form-control" disabled>
                  <option value="SMP/Sederajat">SMP / Sederajat</option>
                  <option value="SMA/Sederajat">SMA / Sederajat</option>
                  <option value="D3">D3</option>
                  <option value="S1" selected>S1</option>
                  <option value="S2">S2</option>
                  <option value="S3">S3</option>
                </select>
            </div>
            <!-- Alamat -->
            <div class="form-group">
                <label for="alamat" class="control-label">Alamat <span style="color: red">*</span></label>
                <textarea id="alamat" class="form-control" rows="3" placeholder="Alamat" name="alamat" disabled></textarea>
            </div>
            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-lg col-xs-12" disabled="disabled">Submit</button>
          </div>
        </form>
      </div>
    </div>
	<!-- Member LAMA check in form -->
   <div id="non-member-old" class="wrapper">
      <div class="check-in col-md-12">
		
        <form class="form" id="non-member" method="post" action="index.php?p=visitor">
          <div class="col-xs-6"> 
			<!-- Nama -->    
            <div class="form-group">
                <label for="nama" class="control-label">Nama <span style="color: red">*</span></label>
                <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama">
            </div>
            <!-- Institusi -->    
            <div class="form-group">
                <label for="institusi" class="control-label">Institusi <span style="color: red">*</span></label>
                <input type="text" name="institusi" class="form-control" id="institusi" placeholder="Institusi">
            </div>
            <!-- Keperluan --> 
            <div id="keperluan" class="form-group keperluan-non-member">
                <label for="keperluan" class="control-label">Keperluan <span style="color: red">*</span></label>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Konsultasi" class="keperluan-non-member">Konsultasi
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Baca buku" class="keperluan-non-member">Baca buku
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Baca standard" class="keperluan-non-member">Baca dokumen standar
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" name="keperluan[]" value="Pembelian standard" class="keperluan-non-member">Pembelian dokumen standar
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" value="Lain-lain" class="keperluan-non-member">
                    <input id="lain-lain" type="text" name="keperluan[]" placeholder="Lainnya" >
                  </label>
                </div>
            </div>
            <!-- Jenis Kelamin -->   
            <div class="form-group jenis-kelamin-non-member">
                <label for="jenis-kelamin" class="control-label">Jenis Kelamin <span style="color: red">*</span></label>
                <div class="radio">
                  <label>
                    <input type="radio" name="jenis-kelamin" value="1">Laki-laki
                  </label>
                </div>
                <div class="radio">
                  <label>
                    <input type="radio" name="jenis-kelamin" value="0">Perempuan
                  </label>
                </div>
            </div>
            <br>
            <span style="color: red; opacity: 0.8">* Required</span>
          </div>
          <div class="col-xs-6">
            <!-- Kelompok Pengguna -->
            <div class="form-group">
                <label for="kelompok" class="control-label">Kelompok Pengguna <span style="color: red">*</span></label>
                <select id="kelompok" name="kelompok" class="form-control">
                  <!-- <option value="Pelaku Usaha">Pelaku Usaha</option>
                  <option value="Ahli">Ahli</option>
                  <option value="Pemerintah">Pemerintah</option>
                  <option value="Mahasiswa">Mahasiswa</option>
                  <option value="Pelajar">Pelajar</option>
                  <option value="MASTAN">MASTAN</option>
                  <option value="LPK">LPK</option>
                  <option value="Lain-lain">Lain-lain</option> -->
                  <?php foreach ($kelompok_options as $option) {?>
                    <option value="<?php echo $option; ?>"><?php echo $option; ?></option>
                  <?php } ?>
                </select>
            </div>
            <!-- Nomor HP -->
            <div class="form-group">
                <label for="no-hp" class="control-label">Nomor Telepon <span style="color: red">*</span></label>
                <input id="no-hp" type="text" name="no-hp" class="form-control" placeholder="Nomor Telepon">
            </div>
            <!-- Email -->
            <div class="form-group">
                <label for="email" class="control-label">Email <span style="color: red">*</span></label>
                <input id="email" type="email" name="email" class="form-control" placeholder="Email">
            </div>
            <!-- Pendidikan Terakhir -->
            <div class="form-group">
                <label for="pendidikan" class="control-label">Pendidikan Terakhir <span style="color: red">*</span></label>
                <select id="pendidikan" name="pendidikan" class="form-control">
                  <option value="SMP/Sederajat">SMP / Sederajat</option>
                  <option value="SMA/Sederajat">SMA / Sederajat</option>
                  <option value="D3">D3</option>
                  <option value="S1" selected>S1</option>
                  <option value="S2">S2</option>
                  <option value="S3">S3</option>
                </select>
            </div>
            <!-- Alamat -->
            <div class="form-group">
                <label for="alamat" class="control-label">Alamat <span style="color: red">*</span></label>
                <textarea id="alamat" class="form-control" rows="3" placeholder="Alamat" name="alamat"></textarea>
            </div>
            <!-- Submit -->
            <button type="submit" class="btn btn-primary btn-lg col-xs-12">Submit</button>
          </div>
        </form>
      </div>
    </div>
    <!-- Checked in -->
    <div id="checked" class="wrapper">
      <div class="col-md-12"> 
        <?=$table?>
      </div>
    </div>
    <!-- Notification -->
    <div id="notification" class="wrapper">
      <div class="alert text-center col-md-6 col-md-offset-3">
        <p></p>
      </div>
    </div>
    <!-- Pop up confirmation -->
    <div id="check-out" class="confirm wrapper">
      <div class="col-md-8 col-md-offset-2">
        <h3>ANDA YAKIN AKAN KELUAR?</h3>
        <a href="#" class="btn btn-lg btn-danger accept">YA</a>
        <a href="#" class="btn btn-lg btn-default cancel">BATAL</a>
      </div>
    </div>
    <!-- Pop up survey -->
    <div id="check-out" class="survey wrapper">
      <form method="post" action="index.php?p=visitor" id="survey">
        <div class="col-md-10 col-md-offset-1">
          <h3>APAKAH ANDA PUAS DENGAN PELAYANAN KAMI?</h3>
          <textarea id="pesan" class="form-control" rows="5" placeholder="" name="pesan" style="display: none;"></textarea>
          <button class="col-xs-6" value="1"><img src="<?= $current_template_dir ?>/images/happy.jpg"><p class="btn-lg btn-success">YA</p></button>
          <button class="col-xs-6" value="0"><img src="<?= $current_template_dir ?>/images/sad.jpg"><p class="btn-lg btn-danger">TIDAK</p></button>
        </div>
        <div class="col-md-12" style="border: none;"><label>
          <input type="checkbox" name="subcribe" value="true" checked="checked"> Saya setuju untuk berlangganan konten perpustakaan BSN
        </label></div>
      </form>
    </div>
  </div>
  <!-- Pemanis -->
  <div id="maskot">
    <img src="<?= $current_template_dir ?>/images/happy.jpg"/>
  </div>
  <!--footer-->
  <div id="footer">
    <div style="width:750px; margin: 20px auto;">
  </div>
</div>
<script type="text/javascript" src="<?= $current_template_dir ?>/js/TweenLite.min.js"></script>
<script type="text/javascript" src="<?= $current_template_dir ?>/js/TweenMax.min.js"></script>
<script type="text/javascript" src="<?= $current_template_dir ?>/js/main.js"></script>
<script type="text/javascript" src="<?= $current_template_dir ?>/js/bootstrapValidator.min.js"></script>
<script type="text/javascript" src="<?= $current_template_dir ?>/js/jquery.dataTables.min.js"></script>
