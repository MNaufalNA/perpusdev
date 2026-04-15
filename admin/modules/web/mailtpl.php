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
    //$judul = trim(strip_tags($_POST['judul']));
    $isi = trim($_POST['isi']);
    
    // check form validity
    if (empty($isi)) {
        utility::jsAlert(__('Yang bertanda bintang harus diisi!'));
        exit();
    } else {
        //$data['mailtpl_judul'] = $dbs->escape_string($judul);
        $data['mailtpl_content'] = $dbs->escape_string($isi);
        $data['mailtpl_create_by'] = $_SESSION['uid'];
        $data['mailtpl_create_date'] = date('Y-m-d H:i:s');
        $data['mailtpl_update_date'] = date('Y-m-d H:i:s');

        // create sql op object
        $sql_op = new simbio_dbop($dbs);
        if (isset($_POST['updateRecordID'])) {
            /* UPDATE RECORD MODE */
            // remove input date
            unset($data['mailtpl_create_date']);
            unset($data['mailtpl_create_by']);
            $data['mailtpl_update_by'] = $_SESSION['uid'];
            // filter update record ID
            $updateRecordID = (integer)$_POST['updateRecordID'];
            // update the data
            $update = $sql_op->update('setneg_mailtpl', $data, 'mailtpl_id='.$updateRecordID);
            if ($update) {
                // write log
                utility::writeLogs($dbs, 'staff', $_SESSION['uid'], 'web', $_SESSION['realname'].' UPDATE template surat data ('.$data['mailtpl_judul'].')');
                utility::jsAlert(__('Template surat data updated'));
                echo '<script type="text/javascript">parent.$(\'#mainContent\').simbioAJAX(parent.$.ajaxHistory[0].url);</script>';
            } else { utility::jsAlert(__('Template surat data FAILED to update!')."\nDEBUG : ".$sql_op->error); }
            exit();
        }
    }
    exit();
}
/* RECORD OPERATION END */

/* search form */
?>
<fieldset class="menuBox">
<div class="menuBoxInner systemIcon">
    <div class="per_title">
        <h2><?php echo __('Template Surat'); ?></h2>
  </div>
    <div class="sub_section">
      <div class="btn-group">
      <a href="<?php echo MWB; ?>web/mailtpl.php" class="btn btn-default"><i class="glyphicon glyphicon-list-alt"></i>&nbsp;<?php echo __('Content List'); ?></a>
      </div>
    <form name="search" action="<?php echo MWB; ?>web/mailtpl.php" id="search" method="get" style="display: inline;"><?php echo __('Search'); ?> :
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
    $rec_q = $dbs->query('SELECT * FROM setneg_mailtpl WHERE mailtpl_id='.$itemID);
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
        $form->delete_button = false;
        // record ID for delete process
        // form record id
        $form->record_id = $itemID;
        // form record title
        $form->record_title = $rec_d['mailtpl_judul'];
        // submit button attribute
        $form->submit_button_attr = 'name="saveData" value="'.__('Update').'" class="btn btn-default"';
    }

    /* Form Element(s) */
    // content title
    $form->addAnything(__('Tipe Surat'), $rec_d['mailtpl_judul']);
    //$form->addTextField('text', 'judul', __('Judul').'*', $rec_d['mailtpl_judul'], 'style="width: 100%;"');
    // content detail
    $form->addTextField('textarea', 'isi', __('Isi').'*', htmlentities($rec_d['mailtpl_content'], ENT_QUOTES), 'class="texteditor" tyle="width: 100%; height: 500px;"');
    // edit mode messagge
    if ($form->edit_mode) {
        echo '<div class="infoBox">'.__('You are going to update Content data'),' : <b>'.$rec_d['mailtpl_judul'].'</b> <br />'.__('Last Updated').' '.$rec_d['mailtpl_update_date'].'</div>'; //mfc
    }
    // print out the form object
    echo $form->printOut();
    // texteditor instance
    ?>
    <script type="text/javascript">
        $('#mainForm').show(function(){
            CKEDITOR.config.extraPlugins = 'justify';
            CKEDITOR.replace( 'isi' );
            $(document).bind('formEnabled', function() {
                CKEDITOR.instances.isi.setReadOnly(false);
            });
        });
    </script>
    <?php
} else {
    /* USER LIST */
    // table spec
    $table_spec = 'setneg_mailtpl AS a';

    // create datagrid
    $datagrid = new simbio_datagrid();
    $datagrid->chbox_property = false;
    if ($can_read AND $can_write) {
        $datagrid->setSQLColumn('a.mailtpl_id',
            'a.mailtpl_judul AS \''.__('Tipe Surat').'\'',
            'a.mailtpl_update_date AS \''.__('Last Updated').'\'');
    } else {
        $datagrid->setSQLColumn('a.mailtpl_judul AS \''.__('Tipe Surat').'\'',
            'a.mailtpl_update_date AS \''.__('Last Updated').'\'');
    }
    $datagrid->setSQLorder('a.mailtpl_update_date DESC');

    // is there any search
    $criteria = 'a.mailtpl_id IS NOT NULL ';
    if (isset($_GET['keywords']) AND $_GET['keywords']) {
       $keywords = $dbs->escape_string($_GET['keywords']);
       $criteria .= " AND MATCH(a.mailtpl_judul) AGAINST('$keywords')";
    }
    $datagrid->setSQLCriteria($criteria);

    // set table and table header attributes
    $datagrid->table_attr = 'align="center" id="dataList" cellpadding="5" cellspacing="0"';
    $datagrid->table_header_attr = 'class="dataListHeader" style="font-weight: bold;"';

    // put the result into variables
    $datagrid_result = $datagrid->createDataGrid($dbs, $table_spec, 20, ($can_read AND $can_write));
    if (isset($_GET['keywords']) AND $_GET['keywords']) {
        $msg = str_replace('{result->num_rows}', $datagrid->num_rows, __('Found <strong>{result->num_rows}</strong> from your keywords')); //mfc
        echo '<div class="infoBox">'.$msg.' : "'.$_GET['keywords'].'"</div>';
    }

    echo $datagrid_result;
}
/* main content end */
