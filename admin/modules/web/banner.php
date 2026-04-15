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
require SIMBIO.'simbio_FILE/simbio_file_upload.inc.php';

// privileges checking
$can_read = utility::havePrivilege('web', 'r');
$can_write = utility::havePrivilege('web', 'w');

if (!$can_read) {
    die('<div class="errorBox">'.__('You don\'t have enough privileges to view this section').'</div>');
}

/* REMOVE IMAGE */
if (isset($_POST['removeAttachment']) && isset($_POST['bid']) && isset($_POST['bfile'])) {
  $_delete = $dbs->query(sprintf('UPDATE setneg_banner SET banner_file=NULL WHERE banner_id=%d', $_POST['bid']));
  if ($_delete) {
    @unlink(sprintf(IMGBS.'banner/%s',$_POST['bfile']));
    exit('<script type="text/javascript">alert(\''.$_POST['bfile'].' successfully removed!\'); $(\'.removeImage, #imageFilename\').remove();</script>');
  }
  exit();
}

/* RECORD OPERATION */
if (isset($_POST['saveData'])) {
    $judul = trim(strip_tags($_POST['judul']));
	$subjudul = trim(strip_tags($_POST['subjudul']));
	
    // check form validity
    if (empty($judul) OR empty($subjudul) OR empty($_FILES['image'])) {
        utility::jsAlert(__('Yang bertanda bintang harus diisi!'));
        exit();
    } else {
        $data['banner_judul'] = $dbs->escape_string($judul);
        $data['banner_sub_judul'] = $dbs->escape_string($subjudul);
        $data['banner_link'] = $dbs->escape_string(trim(strip_tags($_POST['link'])));
        $data['ispublish'] = (int)$_POST['publish'];
		$data['banner_create_by'] = $_SESSION['uid'];
        $data['banner_create_date'] = date('Y-m-d H:i:s');
        $data['banner_update_date'] = date('Y-m-d H:i:s');
		if (!empty($_FILES['image']) AND $_FILES['image']['size']) {;
          // create upload object
          $upload = new simbio_file_upload();
          $upload->setAllowableFormat($sysconf['allowed_images']);
          $upload->setMaxSize($sysconf['max_image_upload']*1024);
          $upload->setUploadDir(IMGBS.'banner');
          $new_filename = str_replace(' ', '_', $_FILES['image']['name']);
          $upload_status = $upload->doUpload('image', $new_filename);
          if ($upload_status == UPLOAD_SUCCESS) {
            $data['banner_file'] = $dbs->escape_string($upload->new_filename);
          }
        }

        // create sql op object
        $sql_op = new simbio_dbop($dbs);
        if (isset($_POST['updateRecordID'])) {
            /* UPDATE RECORD MODE */
            // remove input date
            unset($data['banner_create_date']);
			unset($data['banner_create_by']);
			$data['banner_update_by'] = $_SESSION['uid'];
            // filter update record ID
            $updateRecordID = (integer)$_POST['updateRecordID'];
            // update the data
            $update = $sql_op->update('setneg_banner', $data, 'banner_id='.$updateRecordID);
            if ($update) {
                // write log
                utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' UPDATE banner data ('.$data['banner_judul'].')');
                utility::jsAlert(__('Banner data updated'));
                echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(parent.$.ajaxHistory[0].url);</script>';
            } else { utility::jsAlert(__('Banner data FAILED to update!')."\nDEBUG : ".$sql_op->error); }
            exit();
        } else {
            /* INSERT RECORD MODE */
            // insert the data
            if ($sql_op->insert('setneg_banner', $data)) {
                // write log
                utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' ADD banner data ('.$data['banner_judul'].')');
                utility::jsAlert(__('Banner data saved'));
                echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(\''.$_SERVER['PHP_SELF'].'\');</script>';
            } else { utility::jsAlert(__('Banner data FAILED to save!')."\n".$sql_op->error); }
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
        $content_q = $dbs->query('SELECT banner_judul, banner_file FROM setneg_banner WHERE banner_id='.$itemID);
        $content_d = $content_q->fetch_row();
        if (!$sql_op->delete('setneg_banner', "banner_id='$itemID'")) {
            $error_num++;
        } else {
			// remove file
			if(file_exists(IMGBS.'banner/'.$content_d[1])){
				unlink(IMGBS.'banner/'.$content_d[1]);
			}
            // write log
            utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' DELETE banner ('.$content_d[0].')');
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
	    <h2><?php echo __('Banner'); ?></h2>
  </div>
	<div class="sub_section">
	  <div class="btn-group">
      <a href="<?php echo MWB; ?>web/banner.php" class="btn btn-default"><i class="glyphicon glyphicon-list-alt"></i>&nbsp;<?php echo __('Content List'); ?></a>
      <a href="<?php echo MWB; ?>web/banner.php?action=detail" class="btn btn-default"><i class="glyphicon glyphicon-plus"></i>&nbsp;<?php echo __('Add New Content'); ?></a>
	  </div>
    <form name="search" action="<?php echo MWB; ?>web/banner.php" id="search" method="get" style="display: inline;"><?php echo __('Search'); ?> :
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
    $rec_q = $dbs->query('SELECT * FROM setneg_banner WHERE banner_id='.$itemID);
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
        $form->record_title = $rec_d['banner_judul'];
        // submit button attribute
        $form->submit_button_attr = 'name="saveData" value="'.__('Update').'" class="btn btn-default"';
    }

    /* Form Element(s) */
    // content title
    $form->addTextField('text', 'judul', __('Judul').'*', $rec_d['banner_judul'], 'style="width: 100%;"');
    $form->addTextField('textarea', 'subjudul', __('Caption').'*', htmlentities($rec_d['banner_sub_judul'], ENT_QUOTES), 'style="width: 100%; height: 100px;"');
    $form->addTextField('text', 'link', __('Link'), $rec_d['banner_link'], 'style="width: 100%;overflow: auto;"', 'Isikan sesuai dengan alamat web perpustakaan ini setelah index.php, misal : p=show_detail&id=1.');
    $str_input = '';
    if ($rec_d['banner_file']) {
      $str_input .= '<div id="imageFilename"><a href="'.SWB.'/images/banner/'.$rec_d['banner_file'].'" class="openPopUp notAJAX"><strong>'.$rec_d['banner_file'].'</strong></a> <a href="'.MWB.'web/banner.php" postdata="removeAttachment=true&bid='.$itemID.'&bfile='.$rec_d['banner_file'].'" loadcontainer="imageFilename" class="removeImage makeHidden">'.__('HAPUS').'</a></div>';
    }
    $str_input .= simbio_form_element::textField('file', 'image');
    $str_input .= ' Maximum '.$sysconf['max_image_upload'].' KB.<br>Ukuran gambar 1600px x 900px';
    $form->addAnything(__('Upload File').'*', $str_input);
	$banner_chbox[0] = array('0', __('No'));
    $banner_chbox[1] = array('1', __('Yes'));
    $form->addRadio('publish', __('Publish'), $banner_chbox, $rec_d['ispublish']);
    // edit mode messagge
    if ($form->edit_mode) {
        echo '<div class="infoBox">'.__('You are going to update Content data'),' : <b>'.$rec_d['banner_judul'].'</b> <br />'.__('Last Updated').' '.$rec_d['banner_update_date'].'</div>'; //mfc
    }
    // print out the form object
    echo $form->printOut();
} else {
    /* USER LIST */
    // table spec
    $table_spec = 'setneg_banner AS b';

    // create datagrid
    $datagrid = new simbio_datagrid();
    if ($can_read AND $can_write) {
        $datagrid->setSQLColumn('b.banner_id',
            'b.banner_judul AS \''.__('Judul').'\'',
            'b.banner_sub_judul AS \''.__('Caption').'\'',
            'b.banner_update_date AS \''.__('Last Updated').'\'');
    } else {
        $datagrid->setSQLColumn('b.banner_judul AS \''.__('Judul').'\'',
            'b.banner_sub_judul AS \''.__('Caption').'\'',
            'b.banner_update_date AS \''.__('Last Updated').'\'');
    }
    $datagrid->setSQLorder('b.banner_update_date DESC');

    // is there any search
    $criteria = 'b.banner_id IS NOT NULL ';
    if (isset($_GET['keywords']) AND $_GET['keywords']) {
       $keywords = $dbs->escape_string($_GET['keywords']);
       $criteria .= " AND MATCH(b.banner_judul, b.banner_sub_judul) AGAINST('$keywords')";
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
