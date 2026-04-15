<?php 
define('CURRENT_TEMPLATE_DIR', './'.$sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/'); 
?>

<!DOCTYPE HTML>
<html>
<head>
<title><?php echo $page_title; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Learn Responsive web template, Bootstrap Web Templates, Flat Web Templates, Andriod Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>

<link href="<?php echo CURRENT_TEMPLATE_DIR; ?>css/bootstrap-3.1.1.min.css" rel='stylesheet' type='text/css' />
<!-- jQuery (necessary for Bootspotifstrap's JavaScript plugins) -->
<script src="<?php echo CURRENT_TEMPLATE_DIR; ?>js/jquery.min.js"></script>
<script src="js/jquery-ui.min.js"></script>
<script src="<?php echo CURRENT_TEMPLATE_DIR; ?>js/bootstrap.min.js"></script>
<script src="js/pdfjs/js/flipbook.min.js"></script>
<!-- Custom Theme files -->
<link href="<?php echo CURRENT_TEMPLATE_DIR; ?>css/hijau.css" rel='stylesheet' type='text/css' />
<link href="<?php echo CURRENT_TEMPLATE_DIR; ?>css/style.css" rel='stylesheet' type='text/css' />
<link href="js/pdfjs/css/flipbook.style.css" rel='stylesheet' type='text/css' />
<!-- font-Awesome-->
<link href="<?php echo CURRENT_TEMPLATE_DIR; ?>css/font-awesome.min.css" rel='stylesheet' type='text/css' />
<link href="<?php echo CURRENT_TEMPLATE_DIR; ?>css/font.css" rel='stylesheet' type='text/css' />
<script type="text/javascript">
  $(document).ready(function () {
    $("#container").flipBook({
      pdfUrl:"<?php echo $file_loc_url; ?>",
      pdfPageScale:1.5,
      btnDownloadPages : {enabled:false},
      btnDownloadPdf : {enabled:false},
      btnSound : {enabled:false}
    });
  })
</script>
</head>
<body>
<nav class="navbar navbar-default" role="navigation">
  <div class="container">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="<?php echo 'index.php'?>"><img class="img-responsive" src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/logo.png">
          <div class="title">
            <h1>PERPUSTAKAAN</h1>
            <p>Badan Standardisasi Nasional</p>
          </div>
        </a>
    </div>
  </div>
</nav>
<div class="courses_box1" style="padding: 0em 0; !important;">
  <div id="container" style="position:absolute;width:100%;height:100%"></div>
</div>
<div class="footer" style="padding:.5em !important;">
    <div class="copy" style="margin:1em 0 1em 0 !important;">
     <p>&copy; 2017 Perpustakaan Badan Standardisasi Nasional. All Rights Reserved.</p>
    </div>
</div>
</body>