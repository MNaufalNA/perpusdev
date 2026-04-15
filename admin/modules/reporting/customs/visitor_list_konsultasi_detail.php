<?php
/**
 *
 * Created by
 * @Name    : Oky Desi Aneka
 * @Company : Isatech Indonesia
 * @Email   : support@isatechindonesia.com 
 *
 * Copyright (C) 2010  Arie Nugraha (dicarve@yahoo.com)
 * Modified for Excel output (C) 2010 by Wardiyono (wynerst@gmail.com)
 * 
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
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

/* Library Visitor List */
// 
// key to authenticate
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

require SIMBIO.'simbio_GUI/table/simbio_table.inc.php';
// require SIMBIO.'simbio_GUI/form_maker/simbio_form_table_AJAX.inc.php';
require SIMBIO.'simbio_GUI/template_parser/simbio_template_parser.inc.php'; // --
require SIMBIO.'simbio_GUI/form_maker/simbio_form_table.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
require SIMBIO.'simbio_DB/datagrid/simbio_dbgrid.inc.php';
require SIMBIO.'simbio_DB/simbio_dbop.inc.php';

$page_title = 'Visitors Report';
$reportView = false;
$num_recs_show = 20;
if (isset($_GET['reportView'])) {
    $reportView = true;
}

/* search form end */
/* main content */
if($_POST){
    $sql_op = new simbio_dbop($dbs);

    // $itemID = (integer)isset($_GET['vid'])?$_GET['vid']:0;
    $updateRecordID = $dbs->escape_string(trim($_POST['updateRecordID']));

    $data = $_POST;
    unset($data['saveData']);
    unset($data['updateRecordID']);

    $updateRecordID = $dbs->escape_string($updateRecordID);
    // update the data
    $update = $sql_op->update('visitor_count', $data, 'visitor_id='.$updateRecordID);

    if ($update) {
        utility::jsAlert(__('Visitor List')." Konsultasi berhasil di update");
        // echo '<script type="text/javascript">parent.jQuery(\'#mainContent\').simbioAJAX(parent.jQuery.ajaxHistory[0].url);</script>';
        // echo '<script type="text/javascript">parent.jQuery(\'#reportView\').simbioAJAX(parent.jQuery.ajaxHistory[0].url);</script>';
        echo '<script type="text/javascript">window.history.back(-2);</script>';
        // echo '<script type="text/javascript">parent.$(\'#reportView\').simbioAJAX(parent.jQuery.ajaxHistory[0].url);</script>';
    } else { utility::jsAlert(__('Visitor List')." Konsultasi gagal di update.".__(' Please Contact System Administrator')."\nDEBUG : ".$sql_op->error); }
    exit();
} elseif (isset($_GET['vid'])) {
    if (!($can_read AND $can_write)) {
        die('<div class="errorBox">'.__('You don\'t have enough privileges to view this section').'</div>');
    }
    /* RECORD FORM */
    $itemID = (integer)isset($_GET['vid'])?$_GET['vid']:0;
    $rec_q = $dbs->query('SELECT * FROM visitor_count WHERE visitor_id='.$itemID);
    $rec_d = $rec_q->fetch_assoc();

    // var_dump($rec_d);

    $form = new simbio_form_table('mainForm', $_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'], 'post', 'target="reportView"');
    $form->submit_button_attr = 'name="saveData" value="'.__('Save').'" class="button"';

    $form->edit_mode = true;
    $form->record_title = $rec_d['member_name'];
    $form->record_id = $itemID;

    $form->addDateField('checkin_date', __('Tanggal Konsultasi').'*', isset($rec_d['checkin_date']) ? $rec_d['checkin_date'] : '');
    $form->addTextField('text', 'member_name', __('Nama Pengunjung').'*', $rec_d['member_name'], 'style="width: 100%;" maxlength="255"');
    $jk_options[] = array('0', __('Perempuan'));
    $jk_options[] = array('1', __('Laki-laki'));
    $form->addRadio('gender', __('Jenis Kelamin').'*', $jk_options, $rec_d['gender']?'1':'0');
    $form->addTextField('text', 'institution', __('Institusi').'*', $rec_d['institution'], 'style="width: 100%;" maxlength="100"');
    $form->addTextField('text', 'need', __('Keperluan').'*', $rec_d['need'], 'style="width: 100%;" maxlength="255"');
    
    $kp_options[] = array('Umum', __('Umum'));
    $kp_options[] = array('Mastan', __('Mastan'));
    $kp_options[] = array('UMKM', __('UMKM'));
    $kp_options[] = array('Agen', __('Agen'));
    $kp_options[] = array('Pemerintah Pusat', __('Pemerintah Pusat'));
    $kp_options[] = array('Pemerintah Daerah', __('Pemerintah Daerah'));
    $kp_options[] = array('Lembaga Negara', __('Lembaga Negara'));
    $kp_options[] = array('Lembaga Penelitian', __('Lembaga Penelitian'));
    $kp_options[] = array('Lembaga Pendidikan', __('Lembaga Pendidikan'));
    $kp_options[] = array('Guru', __('Guru'));
    $kp_options[] = array('Pelajar', __('Pelajar'));
    $kp_options[] = array('Dosen', __('Dosen'));
    $kp_options[] = array('Mahasiswa', __('Mahasiswa'));
    $kp_options[] = array('LPK', __('LPK'));
    $kp_options[] = array('Internal user', __('Internal User'));

    $kp_default = $kp_options[] = array('Lain-lain', __('Lain-lain'));
    $form->addSelectList('user_group', __('Kelompok Pengguna').'*', $kp_options, isset($rec_d['user_group']) ? $rec_d['user_group'] : $kp_default, 'style="width: 100%;"');

    $form->addTextField('text', 'user_phone', __('Nomor Telepon').'*', $rec_d['user_phone'], 'style="width: 100%;" maxlength="15" required="required"');
    $form->addTextField('text', 'user_email', __('Email').'*', $rec_d['user_email'], 'style="width: 100%;" maxlength="50" required="required"');

    $pd_options[] = array('SMP/Sederajat', __('SMP/Sederajat'));
    $pd_options[] = array('SMA/Sederajat', __('SMA/Sederajat'));
    $pd_options[] = array('D3', __('D3'));
    $pd_default = $pd_options[] = array('S1', __('S1'));
    $pd_options[] = array('S2', __('S2'));
    $pd_options[] = array('S3', __('S3'));

    $form->addSelectList('user_recent_education', __('Pendidikan'), $pd_options, isset($rec_d['user_group']) ? $rec_d['user_group'] : $pd_default, 'style="width: 100%;"');

    $form->addTextField('textarea', 'user_address', __('Alamat'), $rec_d['user_address'], 'style="width: 100%; height: 100px;"');

    $topik_default = $topik_options[] = array('Penelusuran SNI', __('Penelusuran SNI'));
    $topik_options[] = array('Layanan dokumen standar (SNI dan Non-SNI)', __('Layanan dokumen standar (SNI dan Non-SNI)'));
    $topik_options[] = array('Layanan diklat', __('Layanan diklat'));
    $topik_options[] = array('Layanan SNSU (kalibrasi)', __('Layanan SNSU (kalibrasi)'));
    $topik_options[] = array('Layanan otoritas sponsor (IIN)', __('Layanan otoritas sponsor (IIN)'));
    $topik_options[] = array('Penerapan SNI', __('Penerapan SNI'));
    $topik_options[] = array('Pengembangan SNI', __('Pengembangan SNI'));
    $topik_options[] = array('SNI Corner', __('SNI Corner'));
    $topik_options[] = array('Notifikasi TBT WTO', __('Notifikasi TBT WTO'));
    $topik_options[] = array('Koleksi perpustakaan', __('Koleksi perpustakaan'));
    $topik_options[] = array('Lain-lain', __('Lain-lain'));

    $form->addSelectList('topik', __('Topik').'*', $topik_options, isset($rec_d['topik']) ? $rec_d['topik'] : $topik_default, 'style="width: 100%;"  required="required"');

    // $form->addTextField('text', 'topik', __('Topik').'*', $rec_d['topik'], 'style="width: 100%;" maxlength="255" required="required"');
    $form->addTextField('textarea', 'pertanyaan', __('Pertanyaan').'*', $rec_d['pertanyaan'], 'style="width: 100%; height: 100px;" required="required"');
    $form->addTextField('textarea', 'jawaban', __('Jawaban').'*', $rec_d['jawaban'], 'style="width: 100%; height: 100px;" required="required"');

    echo $form->printOut();
    ?>
    <script type="text/javascript" src="<?php echo JWB; ?>jquery.js"></script>
    <script type="text/javascript" src="<?php echo JWB; ?>ckeditor/ckeditor.js"></script>
    <script type="text/javascript">
        $('#mainForm').show(function(){
            CKEDITOR.config.extraPlugins = 'justify';
            CKEDITOR.replace( 'user_address', {
                filebrowserUploadUrl:"<?php echo MWB; ?>web/upload_image.php"
            });
            CKEDITOR.replace( 'pertanyaan', {
                filebrowserUploadUrl:"<?php echo MWB; ?>web/upload_image.php"
            });
            CKEDITOR.replace( 'jawaban', {
                filebrowserUploadUrl:"<?php echo MWB; ?>web/upload_image.php"
            });
            // $(document).bind('formEnabled', function() {
            //     CKEDITOR.instances.isi.setReadOnly(false);
            // });
        });
        document.body.scrollTop = 0; // For Safari
        document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
    </script>
<?php } ?>