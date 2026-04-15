<?php
/**
 * @Author: ido_alit
 * @Date:   2015-11-12 18:45:37
 * @Last Modified by:   ido_alit
 * @Last Modified time: 2015-11-19 14:15:29
 */

/*
=========================
Be sure that this file not accessed directly
=========================
*/
if (!defined('INDEX_AUTH')) {
  die("can not access this file directly");
} elseif (INDEX_AUTH != 1) {
  die("can not access this file directly");
} 

/* 
=========================
Define current public template directory
=========================
*/
define('CURRENT_TEMPLATE_DIR', $sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/');

/* 
=========================
Load content
=========================
| You can change the layout of template part
| by change/move/remove structure of load content part
*/

/* 
=========================
Load header
- open html tag
- head tag
- open body tag
=========================
*/
include 'part/header.php';

// visitor page
if ($_GET['p'] == 'visitor') {
    echo $main_content;
} else {

// login page
include 'part/nav.php';
?>
<div class="courses_banner">
  	<div class="container">
  		<h3><?php echo 'Login Pustakawan'; ?></h3>
  		<p class="description">
             <?php echo 'Masukan username serta password untuk masuk sebagai ADMINISTRATOR. Di dalam halaman Administrator, Anda memiliki hak akses penuh terhadap aplikasi Perpustakaan BSN'; ?>
        </p>
        <div class="breadcrumb1">
            <ul>
                <li class="icon6"><a href="index.php">Beranda</a></li>
                <li class="current-page"><?php echo 'Login Pustakawan'; ?></li>
            </ul>
        </div>
  	</div>
  </div>
<div class="courses_box1">
   <div class="container">
	  <form class="login" action="index.php?p=loglibris" method="post">
		<p class="lead"><img src="<?php echo $sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/'; ?>images/login_pustakawan.png" style="width:144px"></img></p>
		<div class="form-group">
			<input autocomplete="off" type="text" name="userName" id="userName" class="required form-control" placeholder="Username">
		</div>
		<div class="form-group">
			<input autocomplete="off" type="password" class="password required form-control" placeholder="Password" name="passWord">
		</div>
		<div class="form-group">
			<!--<input type="checkbox" name="remember" value="true"> Ingat saya-->
			<input type="submit" class="btn btn-primary btn-lg1 btn-block" name="logMeIn" value="Login">
		</div>
		<!-- <p>Anda belum memiliki akun? <a href="register.html" title="Sign Up">Daftar</a></p> -->
	 </form>
   </div>
</div>

<?php

/* 
=========================
Load footer
- close body tag
- close html tag
=========================
*/
include 'part/footer.php';

}
