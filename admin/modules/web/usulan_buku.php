<?php
/**
 *
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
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
 *
 */

/* Dynamic content Management section */

// key to authenticate
define('INDEX_AUTH', '1');
// key to get full database access
define('DB_ACCESS', 'fa');

// main system configuration
require '../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-system');
// start the session
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';
require SIMBIO.'simbio_GUI/form_maker/simbio_form_table_AJAX.inc.php';
require SIMBIO.'simbio_GUI/template_parser/simbio_template_parser.inc.php';
require SIMBIO.'simbio_GUI/table/simbio_table.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
require SIMBIO.'simbio_DB/datagrid/simbio_dbgrid.inc.php';
require SIMBIO.'simbio_DB/simbio_dbop.inc.php';

// privileges checking
$can_read = utility::havePrivilege('web', 'r');
$can_write = utility::havePrivilege('web', 'w');

if (!$can_read) {
    die('<div class="errorBox">'.__('You don\'t have enough privileges to view this section').'</div>');
}

/* RECORD OPERATION */
if (isset($_POST['saveData'])) {
	$data['ispublish'] = (int)$_POST['publish'];
    $data['ub_status_usulan'] = $_POST['statusbuku'];
    $data['ub_catatan'] = $_POST['notes'];
	$data['ub_update_date'] = date('Y-m-d H:i:s');

	// create sql op object
	$sql_op = new simbio_dbop($dbs);
	if (isset($_POST['updateRecordID'])) {
		/* UPDATE RECORD MODE */
		// remove input date
		unset($data['ub_create_date']);
		unset($data['ub_create_by']);
		$data['ub_update_by'] = $_SESSION['uid'];
		// filter update record ID
		$updateRecordID = (integer)$_POST['updateRecordID'];
		// update the data
		$update = $sql_op->update('setneg_usulanbuku', $data, 'ub_id='.$updateRecordID);
		if ($update) {
			// write log
			utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' UPDATE usulan buku data ('.$_SESSION['ub_judul'].')');
			utility::jsAlert(__('Usulan buku data updated'));
			echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(parent.$.ajaxHistory[0].url);</script>';
		} else { utility::jsAlert(__('Usulan buku data FAILED to update!')."\nDEBUG : ".$sql_op->error); }
		exit();
	} else {
		/* INSERT RECORD MODE */
		// insert the data
		if ($sql_op->insert('setneg_usulanbuku', $data)) {
			// write log
			utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' ADD usulan buku data ('.$_SESSION['ub_judul'].')');
			utility::jsAlert(__('Usulan buku data saved'));
			echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(\''.$_SERVER['PHP_SELF'].'\');</script>';
		} else { utility::jsAlert(__('Usulan buku data FAILED to save!')."\n".$sql_op->error); }
		exit();
	}
    exit();
} else if (isset($_POST['itemID']) AND !empty($_POST['itemID']) AND isset($_POST['itemAction'])) {
    if (!($can_read AND $can_write)) {
        die();
    }
    /* DATA DELETION PROCESS */
    $sql_op = new simbio_dbop($dbs);
    $failed_array = array();
    $error_num = 0;
    if (!is_array($_POST['itemID'])) {
        // make an array
        $_POST['itemID'] = array((integer)$_POST['itemID']);
    }
    // loop array
    foreach ($_POST['itemID'] as $itemID) {
        $itemID = (integer)$itemID;
        // get content data
        $content_q = $dbs->query('SELECT ub_judul FROM setneg_usulanbuku WHERE ub_id='.$itemID);
        $content_d = $content_q->fetch_row();
        if (!$sql_op->delete('setneg_usulanbuku', "ub_id='$itemID'")) {
            $error_num++;
        } else {
            // write log
            utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' DELETE usulan buku ('.$content_d[0].')');
        }
    }

    // error alerting
    if ($error_num == 0) {
        utility::jsAlert(__('All Data Successfully Deleted'));
        echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(\''.$_SERVER['PHP_SELF'].'?'.$_POST['lastQueryStr'].'\');</script>';
    } else {
        utility::jsAlert(__('Some or All Data NOT deleted successfully!\nPlease contact system administrator'));
        echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(\''.$_SERVER['PHP_SELF'].'?'.$_POST['lastQueryStr'].'\');</script>';
    }
    exit();
}
/* RECORD OPERATION END */

/* search form */
?>
<fieldset class="menuBox">
<div class="menuBoxInner systemIcon">
	<div class="per_title">
	    <h2><?php echo __('Usulan Buku'); ?></h2>
  </div>
	<div class="sub_section">
	  <div class="btn-group">
      <a href="<?php echo MWB; ?>web/usulan_buku.php" class="btn btn-default"><i class="glyphicon glyphicon-list-alt"></i>&nbsp;<?php echo __('Content List'); ?></a>
	  </div>
    <div class="btn-group">
      <?php $_SESSION["xlsquery"] = 'select ub_nama as Nama, ub_asal as "Unit Kerja", ub_judul as Judul, ub_pengarang as Pengarang, ub_edisi as Edisi, ub_penerbit as Penerbit, ub_tempat_terbit as "Tempat Terbit", ub_tahun_terbit as "Tahun Terbit", DATE_FORMAT(ub_create_date, "%d-%m-%Y") as "Tanggal Usulan" from setneg_usulanbuku'; $_SESSION["tblout"] = 'Laporan Usulan Buku';?>
      <a href="<?php echo MWB; ?>reporting/xlsoutput.php" class="button btn btn-default notAJAX"><?php echo __('Export data'); ?></a>
	  </div>
      <div class="btn-group">
      <a href="<?php echo MWB; ?>web/import_usulanbuku.php" class="button btn btn-default"><?php echo __('Import data'); ?></a>
	  </div>
    <form name="search" action="<?php echo MWB; ?>web/usulan_buku.php" id="search" method="get" style="display: inline;"><?php echo __('Search'); ?> :
    <input type="text" name="keywords" size="30" />
    <input type="submit" id="doSearch" value="<?php echo __('Search'); ?>" class="btn btn-default" />
    </form>
  </div>
</div>
</fieldset>
<?php
/* main content */
if (isset($_POST['detail']) OR (isset($_GET['action']) AND $_GET['action'] == 'detail')) {
    if (!($can_read AND $can_write)) {
        die('<div class="errorBox">'.__('You don\'t have enough privileges to view this section').'</div>');
    }
    /* RECORD FORM */
    // try query
    $itemID = (integer)isset($_POST['itemID'])?$_POST['itemID']:0;
    $rec_q = $dbs->query('SELECT * FROM setneg_usulanbuku WHERE ub_id='.$itemID);
    $rec_d = $rec_q->fetch_assoc();

    // create new instance
    $form = new simbio_form_table_AJAX('mainForm', $_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'], 'post');
    $form->submit_button_attr = 'name="saveData" value="'.__('Save').'" class="btn btn-default"';

    // form table attributes
    $form->table_attr = 'align="center" id="dataList" cellpadding="5" cellspacing="0"';
    $form->table_header_attr = 'class="alterCell" style="font-weight: bold;"';
    $form->table_content_attr = 'class="alterCell2"';

    // edit mode flag set
    if ($rec_q->num_rows > 0) {
        $form->edit_mode = true;
        // record ID for delete process
        // form record id
        $form->record_id = $itemID;
        // form record title
        $form->record_title = $rec_d['ub_nama'];
        // submit button attribute
        $form->submit_button_attr = 'name="saveData" value="'.__('Update').'" class="btn btn-default"';
    }

    /* Form Element(s) */
    // content title
	$_SESSION['ub_judul'] = $rec_d['ub_judul'];
	$form->addAnything(__('Pengusul'), $rec_d['ub_nama']);
	$form->addAnything(__('Asal'), $rec_d['ub_asal']);
	$form->addAnything(__('Title'), $rec_d['ub_judul']);
    $form->addAnything(__('Author'), $rec_d['ub_pengarang']);
    $form->addAnything(__('Edition'), $rec_d['ub_edisi']);
    $form->addAnything(__('Publisher'), $rec_d['ub_penerbit']);
    $form->addAnything(__('Place'), $rec_d['ub_tempat_terbit']);
    $form->addAnything(__('Year'), $rec_d['ub_tahun_terbit']);
    $form->addTextField('textarea','notes',__('Notes'), $rec_d['ub_catatan']);
	$ub_chbox[0] = array('0', __('No'));
    $ub_chbox[1] = array('1', __('Yes'));
    $form->addRadio('publish', __('Publish'), $ub_chbox, $rec_d['ispublish']);
    $ubstatus_options[] = ['Dalam Proses Pengadaan', 'Dalam Proses Pengadaan'];
    $ubstatus_options[] = ['Sudah Tersedia', 'Sudah Tersedia'];
    $ubstatus_options[] = ['Ditolak', 'Ditolak'];
    $form->addSelectList('statusbuku', __('Status'), $ubstatus_options, $rec_d['ub_status_usulan']);
    // edit mode messagge
    if ($form->edit_mode) {
        echo '<div class="infoBox">'.__('You are going to update Content data'),' : <b>'.$rec_d['ub_nama'].'</b> <br />'.__('Last Updated').' '.$rec_d['ub_update_date'].'</div>'; //mfc
    }
    // print out the form object
    echo $form->printOut();
} else {
    /* USER LIST */
    // table spec
    $table_spec = 'setneg_usulanbuku AS ub';

    // create datagrid
    $datagrid = new simbio_datagrid();
    if ($can_read AND $can_write) {
        $datagrid->setSQLColumn('ub.ub_id',
            'ub.ub_nama AS \''.__('Pengusul').'\'',
            'ub.ub_asal AS \''.__('Asal Pengusul').'\'',
            'ub.ub_judul AS \''.__('Title').'\'',
            'ub.ub_status_usulan AS \''.__('Status').'\'',
            'ub.ub_update_date AS \''.__('Last Updated').'\'');
    } else {
        $datagrid->setSQLColumn('ub.ub_nama AS \''.__('Pengusul').'\'',
            'ub.ub_asal AS \''.__('Asal Pengusul').'\'',
            'ub.ub_judul AS \''.__('Title').'\'',
            'ub.ub_status_usulan AS \''.__('Status').'\'',
            'ub.ub_update_date AS \''.__('Last Updated').'\'');
    }
    $datagrid->setSQLorder('ub.ub_create_date DESC');

    // is there any search
    $criteria = 'ub.ub_id IS NOT NULL ';
    if (isset($_GET['keywords']) AND $_GET['keywords']) {
       $keywords = $dbs->escape_string($_GET['keywords']);
       $criteria .= " AND MATCH(ub.ub_nama, ub.ub_asal, ub.ub_judul) AGAINST('$keywords')";
    }
    $datagrid->setSQLCriteria($criteria);

    // set table and table header attributes
    $datagrid->table_attr = 'align="center" id="dataList" cellpadding="5" cellspacing="0"';
    $datagrid->table_header_attr = 'class="dataListHeader" style="font-weight: bold;"';
    // set delete proccess URL
    $datagrid->chbox_form_URL = $_SERVER['PHP_SELF'];

    // put the result into variables
    $datagrid_result = $datagrid->createDataGrid($dbs, $table_spec, 20, ($can_read AND $can_write));
    if (isset($_GET['keywords']) AND $_GET['keywords']) {
        $msg = str_replace('{result->num_rows}', $datagrid->num_rows, __('Found <strong>{result->num_rows}</strong> from your keywords')); //mfc
        echo '<div class="infoBox">'.$msg.' : "'.$_GET['keywords'].'"</div>';
    }

    echo $datagrid_result;
}
/* main content end */
