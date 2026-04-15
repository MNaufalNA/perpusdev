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
    //$jenis_sosmed = trim(strip_tags($_POST['jenis_sosmed']));
    $link_sosmed = trim(strip_tags($_POST['link_sosmed']));
    // check form validity
    if (empty($link_sosmed)) {
        utility::jsAlert(__('Title and Address can\'t be empty!'));
        exit();
    } else {
        //$data['sm_type'] = $dbs->escape_string(strip_tags(trim($jenis_sosmed)));
		$data['sm_type'] = (int)$_POST['sm_type'];
        $data['sm_link'] = $dbs->escape_string($link_sosmed);
        $data['ispublish'] = (int)$_POST['publish'];
		$data['sm_create_by'] = $_SESSION['uid'];
        $data['sm_create_date'] = date('Y-m-d H:i:s');
        $data['sm_update_date'] = date('Y-m-d H:i:s');

        // create sql op object
        $sql_op = new simbio_dbop($dbs);
        if (isset($_POST['updateRecordID'])) {
            /* UPDATE RECORD MODE */
			unset($data['sm_type']);
            // remove input date
            unset($data['sm_create_date']);
			unset($data['sm_create_by']);
			$data['sm_update_by'] = $_SESSION['uid'];
            // filter update record ID
            $updateRecordID = (integer)$_POST['updateRecordID'];
            // update the data
            $update = $sql_op->update('setneg_sosialmedia', $data, 'sm_id='.$updateRecordID);
            if ($update) {
                // write log
                utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' UPDATE link data ('.$data['sm_link'].')');
                utility::jsAlert(__('Social media data updated'));
                echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(parent.$.ajaxHistory[0].url);</script>';
            } else { utility::jsAlert(__('Social media data FAILED to update!')."\nDEBUG : ".$sql_op->error); }
            exit();
        } else {
            /* INSERT RECORD MODE */
            // insert the data
            if ($sql_op->insert('setneg_sosialmedia', $data)) {
                // write log
                utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' ADD link data ('.$data['sm_link'].')');
                utility::jsAlert(__('Social media data saved'));
                echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(\''.$_SERVER['PHP_SELF'].'\');</script>';
            } else { utility::jsAlert(__('Social media data FAILED to save!')."\n".$sql_op->error); }
            exit();
        }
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
        $content_q = $dbs->query('SELECT sm_link FROM setneg_sosialmedia WHERE sm_id='.$itemID);
        $content_d = $content_q->fetch_row();
        if (!$sql_op->delete('setneg_sosialmedia', "sm_id='$itemID'")) {
            $error_num++;
        } else {
            // write log
            utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' DELETE link ('.$content_d[0].')');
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
	    <h2><?php echo __('Sosial Media'); ?></h2>
  </div>
	<div class="sub_section">
	  <div class="btn-group">
      <a href="<?php echo MWB; ?>web/socmed.php" class="btn btn-default"><i class="glyphicon glyphicon-list-alt"></i>&nbsp;<?php echo __('Content List'); ?></a>
      <a href="<?php echo MWB; ?>web/socmed.php?action=detail" class="btn btn-default"><i class="glyphicon glyphicon-plus"></i>&nbsp;<?php echo __('Add New Content'); ?></a>
	  </div>
    <form name="search" action="<?php echo MWB; ?>web/socmed.php" id="search" method="get" style="display: inline;"><?php echo __('Search'); ?> :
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
    $rec_q = $dbs->query('SELECT * FROM setneg_sosialmedia WHERE sm_id='.$itemID);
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
        $form->record_title = $rec_d['sm_link'];
        // submit button attribute
        $form->submit_button_attr = 'name="saveData" value="'.__('Update').'" class="btn btn-default"';
    }

    /* Form Element(s) */
    // content title
    //$form->addTextField('text', 'sosmed', __('Jenis Sosial Media').'*', $rec_d['sm_type'], 'style="width: 100%;"');
		
	$sosmed_option[1] = array('1', __('Twitter'));
	$sosmed_option[2] = array('2', __('Facebook'));
	$sosmed_option[3] = array('3', __('Google Plus'));
	$sosmed_option[4] = array('4', __('Youtube'));
	$sosmed_option[5] = array('5', __('Instagram'));
	$form->addSelectList('sm_type', 'Jenis Sosial Media*',$sosmed_option, $rec_d['sm_type']);
			       //($str_elmnt_name, $str_elmnt_label, $array_option, $str_default_selected = '', $str_elmnt_attr = '', $str_elmnt_info = '')
	       //addRadio($str_elmnt_name, $str_elmnt_label, $array_option, $default_checked = '', $str_elmnt_info = '')
	
	$form->addTextField('text', 'link_sosmed', __('Link').'*', $rec_d['sm_link'], 'style="width: 100%;"');
   
	$link_chbox[0] = array('0', __('No'));
    $link_chbox[1] = array('1', __('Yes'));
    $form->addRadio('publish', __('Publish'), $link_chbox, $rec_d['ispublish']);
    // edit mode messagge
    if ($form->edit_mode) {
        echo '<div class="infoBox">'.__('You are going to update Content data'),' : <b>'.$rec_d['sm_link'].'</b> <br />'.__('Last Updated').' '.$rec_d['sm_update_date'].'</div>'; //mfc
    }
    // print out the form object
    echo $form->printOut();
} else {
    /* USER LIST */
    // table spec
    $table_spec = 'setneg_sosialmedia AS sosmed';

    // create datagrid
    $datagrid = new simbio_datagrid();
    if ($can_read AND $can_write) {
        $datagrid->setSQLColumn('sosmed.sm_id',
            'sosmed.sm_type AS \''.__('Jenis Sosial Media').'\'',
            'sosmed.sm_link AS \''.__('Link').'\'',
            'sosmed.sm_update_date AS \''.__('Last Updated').'\'');
    } else {
        $datagrid->setSQLColumn('sosmed.sm_type AS \''.__('Jenis Sosial Media').'\'',
            'sosmed.sm_link AS \''.__('Link').'\'',
            'sosmed.sm_update_date AS \''.__('Last Updated').'\'');
    }
    $datagrid->setSQLorder('sosmed.sm_update_date DESC');

    // is there any search
    $criteria = 'sosmed.sm_id IS NOT NULL ';
    if (isset($_GET['keywords']) AND $_GET['keywords']) {
       $keywords = $dbs->escape_string($_GET['keywords']);
       $criteria .= " AND MATCH(sosmed.sm_type, sosmed.sm_link) AGAINST('$keywords')";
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
