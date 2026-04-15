<?php
/**
 *
 * Copyright (C) 2016, @Smartsolution.co.id 
 * Author : Ridwan Arifin (ridwanosx@gmail.com)
 * Januari 2017
*/

/* Statistik Baca ditempat */

// key to authenticate
error_reporting(0);
define('INDEX_AUTH', '1');

// main system configuration
require '../../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-reporting');
// start the session
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';
// privileges checking
$can_read = utility::havePrivilege('reporting', 'r');
$can_write = utility::havePrivilege('reporting', 'w');

if (!$can_read) {
    die('<div class="errorBox">'.__('You don\'t have enough privileges to access this area!').'</div>');
}
require SIMBIO.'simbio_GUI/template_parser/simbio_template_parser.inc.php';
require SIMBIO.'simbio_GUI/table/simbio_table.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
require SIMBIO.'simbio_GUI/form_maker/simbio_form_element.inc.php';
require SIMBIO.'simbio_DB/datagrid/simbio_dbgrid.inc.php';
require MDLBS.'reporting/report_dbgrid.inc.php';

$page_title = 'Item Usage Report';
$reportView = false;
if (isset($_GET['reportView'])) {
    $reportView = true;
}

if (!$reportView) {
?>
    <!-- filter -->
    <fieldset>
    <div class="per_title">
      <h2><?php echo __('Statistik Baca di tempat'); ?></h2>
    </div>
    
    <div class="sub_section">
    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" target="reportView">
    <div id="filterForm">
        <div class="divRow">
		<table><tr><td>
            <div class="divRowLabel"><?php echo __('Tanggal'); ?></div>
            <div class="divRowContent">
            <?php
            echo simbio_form_element::dateField('startDate');
            ?>
		</td><td width="10">&nbsp;</td><td width="10">&nbsp;</td><td>	
			<div class="divRowLabel"><?php echo __('Sampai'); ?></div>
            <?php
            echo simbio_form_element::dateField('untilDate');
            ?>
            </div>
		</td></tr></table>	
        </div>
        
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Year'); ?></div>
            <div class="divRowContent">
				<select name="year">
					<option value=""></option>
					<?php
					$tahun=date('Y');
					$thn_kemaren=$tahun-1;
					for ($i=$tahun; $i>=$tahun=2015; $i--)
					echo "<option value=$i>$i<br>";
					echo "</option></select>";	
					?>
				</select>
			
            </div>
        </div>
		
		<div class="divRow">
            <div class="divRowLabel"><?php echo __('Collection Type'); ?></div>
            <div class="divRowContent">
            <?php
            $coll_type_q = $dbs->query('SELECT coll_type_id, coll_type_name FROM mst_coll_type');
            $coll_type_options = array();
            $coll_type_options[] = array('0', __('ALL'));
            while ($coll_type_d = $coll_type_q->fetch_row()) {
                $coll_type_options[] = array($coll_type_d[0], $coll_type_d[1]);
            }
            echo simbio_form_element::selectList('collType', $coll_type_options);
            ?>
            </div>
        </div>
		
    </div>
    <div style="padding-top: 10px; clear: both;">
    <input type="button" name="moreFilter" value="<?php echo __('Show More Filter Options'); ?>" />
    <input type="submit" name="applyFilter" value="<?php echo __('Apply Filter'); ?>" />
    <input type="hidden" name="reportView" value="true" />
    </div>
    </form><br/>
	
    </div>
    </fieldset>
    <!-- filter end -->
    <div class="dataListHeader" style="padding: 3px;"><span id="pagingBox"></span></div>
    <iframe name="reportView" id="reportView" src="<?php echo $_SERVER['PHP_SELF'].'?reportView=true'; ?>" frameborder="0" style="width: 100%; height: 500px;"></iframe>
	
<?php

} else {
   ob_start();
   $sort = "asc";
    // table spec
    $table_spec = 'loan_reading AS i
        LEFT JOIN item AS b ON i.item_code=b.item_code
		LEFT JOIN biblio AS c ON b.biblio_id=c.biblio_id';
	//die($table_spec);
    // create datagrid
	if(empty($start_date) AND empty($until_date)){
		$reportgrid = new report_datagrid();
    $reportgrid->setSQLColumn('DISTINCT(i.item_code) AS \''.__('Item Code').'\'',	
		'c.classification AS \''.__('Classification').'\'',
        'c.title AS \''.__('Title').'\'',
        '\'01\' AS \''.__('Jan').'\'',
        '\'02\' AS \''.__('Feb').'\'',
        '\'03\' AS \''.__('Mar').'\'',
        '\'04\' AS \''.__('Apr').'\'',
        '\'05\' AS \''.__('May').'\'',
        '\'06\' AS \''.__('Jun').'\'',
        '\'07\' AS \''.__('Jul').'\'',
        '\'08\' AS \''.__('Aug').'\'',
        '\'09\' AS \''.__('Sep').'\'',
        '\'10\' AS \''.__('Oct').'\'',
        '\'11\' AS \''.__('Nov').'\'',
        '\'12\' AS \''.__('Dec').'\''
        );
    $reportgrid->setSQLorder('c.title ASC');
	
	}else{	
    $reportgrid = new report_datagrid();
    $reportgrid->setSQLColumn('DISTINCT(i.item_code) AS \''.__('Item Code').'\'',
		'c.classification AS \''.__('Classification').'\'',
        'c.title AS \''.__('Title').'\'',
        'f.author_name AS \''.__('Pengarang').'\'',
		'd.publisher_name AS \''.__('Penerbit').'\'',
		'i.tgl_baca AS \''.__('Tanggal dibaca').'\''
        );
    $reportgrid->setSQLorder('c.title '.$sort.'');
	}
	$selected_year = date('Y')-1;	

		if (isset($_GET['year']) AND !empty($_GET['year'])) {
        $selected_year = (integer)$_GET['year'];
		
	}
	//Filter Reporting
	if(isset($_GET['collType']) AND $_GET['collType']!=0){
		$criteria = 'i.read_id IS NOT NULL AND b.coll_type_id=\''.$_GET['collType'].'\' AND i.tgl_baca LIKE \'%'.$selected_year.'%\'';
	}
	else{
		$criteria = 'i.read_id IS NOT NULL AND i.tgl_baca LIKE \'%'.$selected_year.'%\'';
	}
	
    $reportgrid->setSQLCriteria($criteria);
    $start_date = date('Y-m-d');
		if($_GET['startDate'] AND $_GET['untilDate'] AND $_GET['year']){	
			echo '<script type="text/javascript">';
     echo 'alert(\''.__('Kosongkan Tahun apabila memakai filter tanggal. \n Kosongkan Tanggal apabila memakai filter tahun!').'\');';
      echo 'self.close();';
      echo '</script>';
		}
    if (isset($_GET['startDate'])) {
        $start_date = $_GET['startDate'];
    }
    $until_date = date('Y-m-d');
	
    if (isset($_GET['untilDate'])) {
        $until_date = $_GET['untilDate'];
    }
	 $selected_year = date('Y')-1;	
	if(empty($start_date) AND empty($until_date)){
		if (isset($_GET['year']) AND !empty($_GET['year'])) {
        $selected_year = (integer)$_GET['year'];
		
	}
		 // table data
		$reportgrid->setSQLCriteria($criteria);
		//Iset Klasifikasi 0
		
	 if ($_GET['collType']==0) { 		
		 // callback function to show overdued list
		 
    function showUsage($obj_db, $array_data, $int_current_field_num)
    {
        global $selected_year;
	
        $_usage_q = 'SELECT COUNT(*) FROM loan_reading AS l LEFT JOIN item AS b ON l.item_code=b.item_code	
				LEFT JOIN mst_coll_type d ON d.coll_type_id=b.coll_type_id
            WHERE  l.item_code=\''.$array_data[0].'\' AND l.tgl_baca LIKE \''.$selected_year.'-'.$array_data[$int_current_field_num].'%\'';
			//die($_usage_q);
			$data=$obj_db->query($_usage_q);
        $data = $data->fetch_row();
		
        return ($data[0]=='0')?'<span style="color: #ff0000;">0</span>':'<strong>'.$data[0].'</strong>';
    
	}
	 $sql = $dbs->query("SELECT * FROM loan_reading WHERE tgl_baca LIKE '%$selected_year%'");
	  $ketemu = $sql->num_rows;
	if($ketemu > 0)
	{
    // modify column value
    $reportgrid->modifyColumnContent(3, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(4, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(5, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(6, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(7, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(8, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(9, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(10, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(11, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(12, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(13, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(14, 'callback{showUsage}');

    // no sort column
    $reportgrid->disableSort(__('Jan'), __('Feb'), __('Mar'), __('Apr'), __('May'), __('Jun'), __('Jul'), __('Aug'), __('Sep'), __('Oct'), __('Nov'), __('Dec'));
	 $reportgrid->setSQLorder('i.item_code '.$sort.'');
    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, 50);
	
    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo '</script>';
	$satu = '01';
	$dua = '02';
	$tiga = '03';
	$empat = '04';
	$lima = '05';
	$enam = '06';
	$tujuh = '07';
	$delapan = '08';
	$sembilan = '09';
	$sepuluh = '10';
	$sebelas = '11';
	$duabelas = '12';
	$xlsquery = 'SELECT DISTINCT(i.item_code) AS \''.__('Item Code').'\','.
		'c.classification AS \''.__('Classification').'\','.
        'c.title AS \''.__('Title').'\','.
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$satu.'%\') AS \''.__('Jan').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$dua.'%\') AS \''.__('Feb').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$tiga.'%\') AS \''.__('Mar').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$empat.'%\') AS \''.__('Apr').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$lima.'%\') AS \''.__('May').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$enam.'%\') AS \''.__('Jun').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$tujuh.'%\') AS \''.__('Jul').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$delapan.'%\') AS \''.__('Aug').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$sembilan.'%\') AS \''.__('Sep').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$sepuluh.'%\') AS \''.__('Oct').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$sebelas.'%\') AS \''.__('Nov').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$duabelas.'%\') AS \''.__('Des').'\''.	
		' FROM '.$table_spec.' order by i.item_code '.$sort.'';
		//die($xlsquery);
	unset($_SESSION['xlsdata']); 
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "onsite_report";
	echo '<p><a href="../xlsoutput.php" class="button"><input type="button" value="Export to Excel"></a></p>';
    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
	//Iset Klasifikasi
	}
		else{
			echo'<div id="pageContent"><table width="100%" class="dataListPrinted" cellpadding="3" cellspacing="1">
<tbody><tr><td  style="color: red; background-color: #CCCCCC;">Tidak Ada Data</td></tr></tbody></table></div>';
		}
	}elseif($_GET['collType']){
		
		function showUsage($obj_db, $array_data, $int_current_field_num)
    {
        global $selected_year;
	
        $_usage_q = 'SELECT COUNT(*) FROM loan_reading AS l LEFT JOIN item AS b ON l.item_code=b.item_code	
				LEFT JOIN mst_coll_type d ON d.coll_type_id=b.coll_type_id
            WHERE  b.coll_type_id=\''.$_GET['collType'].'\' AND l.item_code=\''.$array_data[0].'\' AND l.tgl_baca LIKE \''.$selected_year.'-'.$array_data[$int_current_field_num].'%\'';
			//die($_usage_q);
			$data=$obj_db->query($_usage_q);
        $data = $data->fetch_row();
        return ($data[0]=='0')?'<span style="color: #ff0000;">0</span>':'<strong>'.$data[0].'</strong>';
    }
	$sql = $dbs->query("SELECT * FROM loan_reading WHERE tgl_baca LIKE '%$selected_year%'");
	  $ketemu = $sql->num_rows;
	  if($ketemu > 0)
	{
	//Perubahan 20170128 - Ridwan Arifin (Export Excel Berdasarkan Tahun)
    // modify column value
    $reportgrid->modifyColumnContent(3, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(4, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(5, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(6, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(7, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(8, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(9, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(10, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(11, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(12, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(13, 'callback{showUsage}');
    $reportgrid->modifyColumnContent(14, 'callback{showUsage}');

    // no sort column
    $reportgrid->disableSort(__('Jan'), __('Feb'), __('Mar'), __('Apr'), __('May'), __('Jun'), __('Jul'), __('Aug'), __('Sep'), __('Oct'), __('Nov'), __('Dec'));
	$reportgrid->setSQLorder('i.item_code '.$sort.'');
    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, 50);

    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo '</script>';
	$satu = '01';
	$dua = '02';
	$tiga = '03';
	$empat = '04';
	$lima = '05';
	$enam = '06';
	$tujuh = '07';
	$delapan = '08';
	$sembilan = '09';
	$sepuluh = '10';
	$sebelas = '11';
	$duabelas = '12';
	$xlsquery = 'SELECT DISTINCT(i.item_code) AS \''.__('Item Code').'\','.
		'c.classification AS \''.__('Classification').'\','.
        'c.title AS \''.__('Title').'\','.
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$satu.'%\') AS \''.__('Jan').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$dua.'%\') AS \''.__('Feb').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$tiga.'%\') AS \''.__('Mar').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$empat.'%\') AS \''.__('Apr').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$lima.'%\') AS \''.__('May').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$enam.'%\') AS \''.__('Jun').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$tujuh.'%\') AS \''.__('Jul').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$delapan.'%\') AS \''.__('Aug').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$sembilan.'%\') AS \''.__('Sep').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$sepuluh.'%\') AS \''.__('Oct').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$sebelas.'%\') AS \''.__('Nov').'\','.		
        '(SELECT COUNT(*) FROM loan_reading WHERE item_code=i.item_code AND tgl_baca LIKE \''.$selected_year.'-'.$duabelas.'%\') AS \''.__('Des').'\''.		
		' FROM '.$table_spec.'';
		
	unset($_SESSION['xlsdata']); 
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "onsite_report";
	echo '<p><a href="../xlsoutput.php" class="button"><input type="button" value="Export to Excel"></a></p>';
    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
	}
	else{
			echo'<div id="pageContent"><table width="100%" class="dataListPrinted" cellpadding="3" cellspacing="1">
<tbody><tr><td style="color: red; background-color: #CCCCCC;">Tidak Ada Data</td></tr></tbody></table></div>';
		}
	}	    
	
   	}else if($_GET['collType']==0){
		
    // table spec
    $table_spec = 'loan_reading a 
		INNER JOIN item b ON b.item_code=a.item_code
		LEFT JOIN biblio c ON c.biblio_id=b.biblio_id
		INNER JOIN mst_author d ON d.author_id=a.author_id
		LEFT JOIN mst_publisher e ON e.publisher_id=c.publisher_id
		LEFT JOIN mst_coll_type f ON f.coll_type_id=b.coll_type_id
		WHERE TO_DAYS(a.tgl_baca) BETWEEN TO_DAYS(\''.$start_date.'\') AND TO_DAYS(\''.$until_date.'\') GROUP BY b.item_code';
			
		//die($table_spec);
    // create datagrid
	
    $reportgrid = new report_datagrid();
    $reportgrid->setSQLColumn('a.item_code AS \''.__('Item Code').'\'',
		'c.classification AS \''.__('Classification').'\'',
        'c.title AS \''.__('Title').'\'',
        'd.author_name AS \''.__('Pengarang').'\'',
		'e.publisher_name AS \''.__('Penerbit').'\'',
		'a.tgl_baca AS \''.__('Tanggal dibaca').'\''
        );
    $reportgrid->setSQLorder('c.title '.$sort.'');
	 $reportgrid->column_width = array('3%', '3%', '17%','10%', '10%', '13%');
    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, 50);

    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo '</script>';
	
	$xlsquery = 'SELECT a.item_code AS \''.__('Kode Eksemplar').'\''.
        ', c.classification AS \''.__('Klasifikasi').'\''.
        ', c.title AS \''.__('Judul').'\''.
		', d.author_name AS \''.__('Pengarang').'\''.
		', e.publisher_name AS \''.__('Penerbit').'\''.
		', a.tgl_baca AS \''.__('Tanggal Baca').'\''.
		' FROM '.$table_spec.'';
	unset($_SESSION['xlsdata']); 
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "onsite_report";
	echo '<p><a href="../xlsoutput.php" class="button"><input type="button" value="Export to Excel"></a></p>';
    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
	}else{
		// table spec
    $table_spec = 'loan_reading a 
		INNER JOIN item b ON b.item_code=a.item_code
		LEFT JOIN biblio c ON c.biblio_id=b.biblio_id
		INNER JOIN mst_author d ON d.author_id=a.author_id
		LEFT JOIN mst_publisher e ON e.publisher_id=c.publisher_id
		LEFT JOIN mst_coll_type f ON f.coll_type_id=b.coll_type_id
		WHERE b.coll_type_id=\''.$_GET['collType'].'\' AND TO_DAYS(a.tgl_baca) BETWEEN TO_DAYS(\''.$start_date.'\') AND TO_DAYS(\''.$until_date.'\') GROUP BY b.item_code';
			
	//die($table_spec);
    // create datagrid
	
    $reportgrid = new report_datagrid();
    $reportgrid->setSQLColumn('DISTINCT(a.item_code) AS \''.__('Item Code').'\'',
		'c.classification AS \''.__('Classification').'\'',
        'c.title AS \''.__('Title').'\'',
        'd.author_name AS \''.__('Pengarang').'\'',
		'e.publisher_name AS \''.__('Penerbit').'\'',
		'a.tgl_baca AS \''.__('Tanggal dibaca').'\''
        );
    $reportgrid->setSQLorder('c.title '.$sort.'');
	 $reportgrid->column_width = array('3%', '3%', '17%','10%', '10%', '13%');
    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, 50);

    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo '</script>';
	
	$xlsquery = 'SELECT DISTINCT(a.item_code) AS \''.__('Kode Eksemplar').'\''.
        ', c.classification AS \''.__('Klasifikasi').'\''.
        ', c.title AS \''.__('Judul').'\''.
		', d.author_name AS \''.__('Pengarang').'\''.
		', e.publisher_name AS \''.__('Penerbit').'\''.
		', a.tgl_baca AS \''.__('Tanggal Baca').'\''.
		' FROM '.$table_spec.'';
	unset($_SESSION['xlsdata']); 
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "onsite_report";
	echo '<p><a href="../xlsoutput.php" class="button"><input type="button" value="Export to Excel"></a></p>';
    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
	}
}

