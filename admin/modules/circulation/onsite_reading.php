<?php
/**
 *
 * Slims customizing
 * Copyright (C) 2016, @Smartsolution.co.id 
 * Author : Heru Setiawan (heru.setiawan91@gmail.com)
 */

/* Overdues Report */

// key to authenticate
define('INDEX_AUTH', '1');

// main system configuration
require '../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-circulation');
// start the session
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';
// privileges checking
$can_read = utility::havePrivilege('circulation', 'r') || utility::havePrivilege('reporting', 'r');
$can_write = utility::havePrivilege('circulation', 'w') || utility::havePrivilege('reporting', 'w');

if (!$can_read) {
    die('<div class="errorBox">'.__('You don\'t have enough privileges to access this area!').'</div>');
}

require SIMBIO.'simbio_GUI/table/simbio_table.inc.php';
require SIMBIO.'simbio_GUI/form_maker/simbio_form_element.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
require SIMBIO.'simbio_DB/datagrid/simbio_dbgrid.inc.php';
require MDLBS.'reporting/report_dbgrid.inc.php';

$page_title = 'Statistik Baca di Tempat';
$reportView = false;
$num_recs_show = 5;
if (isset($_GET['reportView'])) {
    $reportView = true;
}

if (!$reportView) {
?>
    <!-- filter -->
    <fieldset>
    <div class="per_title">
    	<h2><?php echo __('Baca di Tempat'); ?></h2>
    </div>    
    <div class="sub_section">
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" target="reportView" method="get" style="display: inline;">
   
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Silahkan pindai barcode koleksi yang telah dibaca'); ?></div>
            <div class="divRowContent">
            <?php
            echo simbio_form_element::textField('text', 'quickReadID', '', 'style="width: 50%"');
            ?>
	   <input type="hidden" name="reportView" value="true" />
		<input type="submit" name="submit" value="<?php echo __('Masukkan'); ?>" class="button" />
            </div>
        </div>
    </form>
    </div>
    </fieldset>
	<div class="dataListHeader" style="padding: 3px;"><span class="pagingBox"></span></div>
    <iframe name="reportView" id="reportView" src="<?php echo $_SERVER['PHP_SELF'].'?reportView=true'; ?>" frameborder="0" style="width: 100%; height: 500px;"></iframe>
    <!-- filter end -->
   <?php 
}else{
	
	ob_start();	
 if (isset($_GET['quickReadID'])) {
	 if($_GET['quickReadID']==''){
			echo'<div id="pageContent"><table width="100%" class="dataListPrinted" cellpadding="3" cellspacing="1">
				<tbody><tr><td style="color: red; background-color: #CCCCCC;">'.__('Tidak ada barcode yang anda masukan').'</td></tr></tbody></table></div>';
		}else{	
	 
      $resct = $_GET['quickReadID'];	
	  //print $_GET['quickReadID'];
	// membaca data ke table item dan biblio
	 // is there any search
	 $return_date = date('Y-m-d');
  $table_spec = 'loan_reading a 
		INNER JOIN item b ON b.item_code=a.item_code
		LEFT JOIN biblio c ON c.biblio_id=b.biblio_id
		INNER JOIN mst_author d ON d.author_id=a.author_id
		LEFT JOIN mst_publisher e ON e.publisher_id=c.publisher_id
		LEFT JOIN mst_coll_type f ON f.coll_type_id=b.coll_type_id';
	//die($table_spec);
  // create datagrid
  $reportgrid = new report_datagrid();
  $reportgrid->setSQLColumn('a.item_code AS \''.__('Item Code').'\'',
        'c.title AS \''.__('Title').'\'',
        'd.author_name AS \''.__('Pengarang').'\'',
		'e.publisher_name AS \''.__('Penerbit').'\'',
		'a.tgl_baca AS \''.__('Tanggal dibaca').'\''
        );
  $reportgrid->setSQLorder('a.read_id DESC');
  $criteria = 'a.status=1 AND a.tgl_baca LIKE "'.$return_date.'%"';
	
    $reportgrid->setSQLCriteria($criteria);
	//Kondisi data kosong
		
	if(!isset($_GET['page']))
	{
		$return_dates = date('Y-m-d');
	$loan_info2 = "SELECT a.item_code,  e.author_id,b.title,b.image, e.author_name, c.publisher_name FROM item a
        LEFT JOIN biblio AS b ON b.biblio_id=a.biblio_id
		LEFT JOIN mst_publisher c ON c.publisher_id=b.publisher_id 
						LEFT JOIN biblio_author d ON d.biblio_id=b.biblio_id
						INNER JOIN mst_author e ON e.author_id=d.author_id
        WHERE a.item_code='".$dbs->escape_string($_GET['quickReadID'])."'";
		$sql=$dbs->query($loan_info2);
		if($sql->num_rows >= 1)
		{
		$r=$sql->fetch_assoc();
		$author=$r['author_id'];
		$read=$_GET['quickReadID'];
		$return_date = date('Y-m-d H:i:s');
		
		$code = '1';
		
		//Proses insert baca di tempat
		$sql_qu='INSERT INTO loan_reading (item_code, author_id, status, tgl_baca) VALUES
			(\''.$read.'\',\''.$author.'\',  \''.$code.'\', \''.$return_date.'\')';
			//die($sql_qu);
			
		$insert=$dbs->query($sql_qu);	
		if(isset($insert))
		{
				
        echo'<table>';
        echo'<tr><td width="5"></td><td colspan="5">Berhasil Tersimpan</td></tr>';
        echo'</table>';
		}
		}
		}
	
	
	if(!isset($_GET['page'])){
	$posisi=0;
	$_GET['page']=1;
	
}
else{
	
		?>
	 <fieldset>
    <div class="per_title">
    	<h2><?php echo __('Baca di Tempat'); ?></h2>
    </div>    
    <div class="sub_section">
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" target="reportView" method="get" style="display: inline;">
   
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Silahkan pindai barcode koleksi yang telah dibaca'); ?></div>
            <div class="divRowContent">
            <?php
            echo simbio_form_element::textField('text', 'quickReadID', '', 'style="width: 50%"');
            ?>
	   <input type="hidden" name="reportView" value="true" />
		<input type="submit" name="submit" value="<?php echo __('Masukkan'); ?>" class="button" />
            </div>
        </div>
    </form>
    </div>
    </fieldset>
	<div class="dataListHeader" style="padding: 3px;"><span class="pagingBox"></span></div>
	
	<?php
	$posisi = ($_GET['page']-1) * $num_recs_show;
	//Perubahan 20170130 - Ridwan Arifin (Input Barcode saat paging kedua dan seterusnya
}		
	
		$return_dates = date('Y-m-d');
		$loan_info= 	"SELECT a.read_id, a.item_code,d.author_id, c.title, c.image, d.author_name, e.publisher_name, a.tgl_baca,a.read_id FROM loan_reading a 
		INNER JOIN item b ON b.item_code=a.item_code
		LEFT JOIN biblio c ON c.biblio_id=b.biblio_id
		INNER JOIN mst_author d ON d.author_id=a.author_id
		LEFT JOIN mst_publisher e ON e.publisher_id=c.publisher_id
		LEFT JOIN mst_coll_type f ON f.coll_type_id=b.coll_type_id
						WHERE a.status=1 AND a.tgl_baca LIKE '$return_dates%' ORDER BY a.read_id DESC LIMIT $posisi,5";	
		//die($loan_info);
		
		$cont=$dbs->query($loan_info);
		while($rsl=$cont->fetch_assoc()){
			// die($author);
			if ($cont->num_rows < 1) {
				echo'<div id="pageContent"><table width="100%" class="dataListPrinted" cellpadding="3" cellspacing="1">
						<tbody><tr><td style="color: red; background-color: #CCCCCC;">'.__('Tidak ada barcode yang anda masukan').'</td></tr></tbody></table></div>';
					
			} else {		
				//Table Data
				  echo'<table width="100%">';
		          echo'<tr>';
		          echo '<td width="25" rowspan="3">';
				  if($rsl['image']==''){
					   echo '<img src="'.SWB.'images/default/image.png" style="border: 1px solid #999999" />';
		        }else{           
		            echo '<img src="'.SWB.'images/docs/'.$rsl['image'].'" width="90" style="border: 1px solid #999999" />';
		        }
				  
				 echo'</td><td width="100">Judul Buku</td><td width="5">:</td><td><b>'.$rsl['title'].'</b></td>';
		          echo '</tr>';
				  echo '<tr><td>Pengarang</td><td width="5">:</td><td>'.$rsl['author_name'].'</td></tr>';
				  echo '<tr><td>Penerbit</td><td width="5">:</td><td>'.$rsl['publisher_name'].'</td></tr>';
				   echo'</table><br/>';
		    
			}	
		}

	 $reportgrid->createDataGrid($dbs, $table_spec, 5);
	

?>
<iframe name="reportView" id="reportView" src="<?php echo $_SERVER['PHP_SELF'].'?reportView=true'; ?>" frameborder="0" style="width: 100%; height: 500px;"></iframe>
<script type="text/javascript" src="<?php echo JWB.'jquery.js'; ?>"></script>
  <script type="text/javascript" src="<?php echo JWB.'updater.js'; ?>"></script>
  <script type="text/javascript">
  // registering event for send email button
  $(document).ready(function() {
      parent.$('.pagingBox').html('<?php echo str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set) ?>');
      $('a.usingAJAX').click(function(evt) {
          evt.preventDefault();
          var anchor = $(this);
          // get anchor href
          var url = anchor.attr('href');
          var postData = anchor.attr('postdata');
          var loadContainer = anchor.attr('loadcontainer');
          if (loadContainer) { container = jQuery('#'+loadContainer); }
          // set ajax
          if (postData) {
              container.simbioAJAX(url, {method: 'post', addData: postData});
          } else {
              container.simbioAJAX(url, {addData: {ajaxload: 1}});
          }
      });
  });
  </script>
  <?php
}
  $content = ob_get_clean();
  // include the page template
  require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
 }
}
