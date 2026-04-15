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

require SIMBIO.'simbio_GUI/template_parser/simbio_template_parser.inc.php';
require SIMBIO.'simbio_GUI/table/simbio_table.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
require SIMBIO.'simbio_GUI/form_maker/simbio_form_element.inc.php';
require SIMBIO.'simbio_DB/datagrid/simbio_dbgrid.inc.php';
require MDLBS.'reporting/report_dbgrid.inc.php';

$page_title = 'Visitors Report';
$reportView = false;
$num_recs_show = 20;
if (isset($_GET['reportView'])) {
    $reportView = true;
}

if (!$reportView) {
?>
    <script type="text/javascript">
    $(document).ready(function(){
        var search = document.querySelector('#group');
        var results = document.querySelector('#groupName');
        var templateContent = document.querySelector('#groupTemplate').content;
        search.addEventListener('keyup', function handler(event) {
            while (results.children.length) results.removeChild(results.firstChild);
            var inputVal = new RegExp(search.value.trim(), 'i');
            var set = Array.prototype.reduce.call(templateContent.cloneNode(true).children, function searchFilter(frag, item, i) {
                if (inputVal.test(item.textContent) && frag.children.length < 4) frag.appendChild(item);
                return frag;
            }, document.createDocumentFragment());
            results.appendChild(set);
        });
    })
    </script>
    <!-- filter -->
    <fieldset>
    <div class="per_title">
    	<h2><?php echo __('Visitor List'); ?> Konsultasi</h2>
	  </div>
    <div class="infoBox">
    <?php echo __('Report Filter'); ?>
    </div>
    <div class="sub_section">
    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" target="reportView">
    <div id="filterForm">
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Tanggal Konsultasi'); ?></div>
            <div class="divRowContent">
                <div class="divRowLabel pull-left" style="float: left;padding-right: 10px;">
                    <?php echo __('From');?>
                    <div class="divRowContent">
                    <?php echo simbio_form_element::dateField('startDate', date('Y-m-d')); ?>
                    </div>
                </div>
                <div class="divRowLabel">
                    <?php echo __('Sampai');?>
                    <div class="divRowContent">
                    <?php echo simbio_form_element::dateField('untilDate', date('Y-m-d')); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Visitor ID').'/'.__('Visitor Name'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::textField('text', 'id_name', '', 'style="width: 50%"'); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Jenis kelamin'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::selectList('gender', array('',array(1,'Laki-laki'),'Perempuan'),''); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Institution'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::textField('text', 'institution', '', 'style="width: 50%"'); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Address'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::textField('text', 'alamat', '', 'style="width: 50%"'); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Phone'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::textField('text', 'phone', '', 'style="width: 50%"'); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Email'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::textField('text', 'email', '', 'style="width: 50%"'); ?>
            </div>
        </div>        
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Kelompok Pengguna'); ?></div>
            <div class="divRowContent">
                <!-- <template id="groupTemplate">
                    <?php
                    // $group_name = $dbs->query('SELECT DISTINCT(user_group) FROM visitor_count ORDER BY user_group');
                    // while ($row = $group_name->fetch_assoc()) {
                    //     $hasil[] = explode(', ', $row['user_group']);
                    // }
                    // $template = array();
                    // foreach ($hasil as $key) {
                    //     if (is_array($key)) {
                    //         $template = array_merge($template, $key);
                    //     } else {
                    //         $template[count($template)] = $key;
                    //     }
                    // }
                    // $template = array_unique($template);
                    // sort($template);
                    ?>
                </template> -->
                <?php
                    $kp_options = array();
                    $kp_options[] = array('', '');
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
                ?>
                <?php echo simbio_form_element::selectList('group', $kp_options, ''); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Record each page'); ?></div>
            <div class="divRowContent"><input type="text" name="recsEachPage" size="3" maxlength="3" value="<?php echo $num_recs_show; ?>" /> <?php echo __('Set between 20 and 200'); ?></div>
        </div>
    </div>
    <div style="padding-top: 10px; clear: both;">
    <input type="button" name="moreFilter" value="<?php echo __('Show More Filter Options'); ?>" />
    <button class="btn" name="applyFilter" value="apply"><?php echo __('Apply Filter'); ?></button>
    <button class="btn" name="applyFilter" value="clear"><?php echo __('Clear Filter'); ?></button>
    <input type="hidden" name="reportView" value="true" />
    <div class="btn-group">
      <a target="blank" href="<?php echo MWB; ?>reporting/customs/print.php" class="button btn btn-default notAJAX"><?php echo __('Print data'); ?></a>
      <?php $_SESSION["xlsquery"] = ''; $_SESSION["tblout"] = 'Daftar pengunjung konsultasi';?>
      <a href="<?php echo MWB; ?>reporting/xlsoutput.php" class="button btn btn-default notAJAX"><?php echo __('Export data'); ?></a>
    </div>
    </div>
    </form>
	</div>
    </fieldset>
    <!-- filter end -->
    <div class="dataListHeader" style="padding: 3px;"><span id="pagingBox"></span></div>
    <iframe name="reportView" id="reportView" src="<?php echo $_SERVER['PHP_SELF'].'?reportView=true'; ?>" frameborder="0" style="width: 100%; height: 500px;"></iframe>
<?php
} else {
    ob_start();
    // table spec
    $table_spec = 'visitor_count AS vc, (select @rownum:=0) r';
    $table_spec_export = 'visitor_count AS vc';

    // create datagrid
    $reportgrid = new report_datagrid();
    $reportgrid->show_print_btn = FALSE;
    $reportgrid->setSQLColumn(
        "CONCAT('<a href=\"".MWB."reporting/customs/visitor_list_konsultasi_detail.php?vid=',vc.visitor_id,'\" title=\"Edit\"><i class=\"btn btn-primary glyphicon glyphicon-edit\"></i></a>', '<br/>' ,'<a href=\"".MWB."reporting/customs/print.php?vid=',vc.visitor_id,'\" target=\"blank\" title=\"Cetak Antrian\"><i class=\"btn glyphicon glyphicon-print\"></i></a>', '<br/>' ,'<a onclick=\"finishAction(',vc.visitor_id,',',isfinished,')\" href=\"#\" title=\"Selesai Konsultasi\"><i class=\"btn btn-danger ',if(isfinished = 0, '', 'disabled'),' glyphicon glyphicon-remove\"></i></a>') AS ' '",
        'vc.antrean \''.__('No Antrean').'\'',
        'vc.checkin_date AS \''.__('Tanggal Konsultasi').'\'',
        'vc.member_name AS \''.__('Visitor Name').'\'',
        'if(vc.gender = 1,\'Laki-laki\',\'Perempuan\') AS \''.__('Gender').'\'',
        'vc.institution AS \''.__('Institution').'\'',
        'vc.user_address AS \''.__('Alamat').'\'',
        'vc.user_phone AS \''.__('Phone Number').'\'',
        'vc.user_email AS \''.__('Email').'\'',
        'vc.need AS \''.__('Keperluan').'\'',
        'vc.user_group AS \''.__('Kelompok Pengguna').'\'',
        'IF(vc.isfinished = 1, \'Sudah Konsultasi\', \'Belum Konsultasi\') AS \''.__('Status').'\'',
        'vc.topik AS \''.__('Topik').'\'',
        'vc.pertanyaan AS \''.__('Pertanyaan').'\'',
        'vc.jawaban AS \''.__('Jawaban').'\'');
    $reportgrid->setSQLorder('vc.checkin_date DESC, vc.isfinished DESC, vc.antrean ASC');

    // is there any search
    $criteria = 'vc.visitor_id IS NOT NULL AND vc.need LIKE \'%konsultasi%\'';
    if (isset($_GET['id_name']) AND !empty($_GET['id_name'])) {
        $id_name = $dbs->escape_string($_GET['id_name']);
        $criteria .= ' AND (vc.member_id LIKE \'%'.$id_name.'%\' OR vc.member_name LIKE \'%'.$id_name.'%\')';
    }
    if (isset($_GET['gender']) AND !empty($_GET['gender'])) {
        $gender = $_GET['gender'] == 1 ? 1 : 0;
        $criteria .= ' AND vc.gender = \''.$gender.'\'';
    }
    if (isset($_GET['institution']) AND !empty($_GET['institution'])) {
        $institution = $dbs->escape_string(trim($_GET['institution']));
        $criteria .= ' AND vc.institution LIKE \'%'.$institution.'%\'';
    }
    if (isset($_GET['phone']) AND !empty($_GET['phone'])) {
        $phone = $dbs->escape_string(trim($_GET['phone']));
        $criteria .= ' AND vc.user_phone LIKE \'%'.$phone.'%\'';
    }
    if (isset($_GET['email']) AND !empty($_GET['email'])) {
        $email = $dbs->escape_string(trim($_GET['email']));
        $criteria .= ' AND vc.user_email LIKE \'%'.$email.'%\'';
    }
    if (isset($_GET['alamat']) AND !empty($_GET['alamat'])) {
        $alamat = $dbs->escape_string(trim($_GET['alamat']));
        $criteria .= ' AND vc.user_address LIKE \'%'.$alamat.'%\'';
    }
    if (isset($_GET['group']) AND !empty($_GET['group'])) {
        $group = $dbs->escape_string(trim($_GET['group']));
        $criteria .= ' AND vc.user_group LIKE \'%'.$group.'%\'';
    }
    // register date
    if (isset($_GET['startDate']) AND isset($_GET['untilDate'])) {
        $criteria .= ' AND (TO_DAYS(vc.checkin_date) BETWEEN TO_DAYS(\''.$_GET['startDate'].'\') AND
            TO_DAYS(\''.$_GET['untilDate'].'\'))';
    }

    if (isset($_GET['recsEachPage'])) {
        $recsEachPage = (integer)$_GET['recsEachPage'];
        $num_recs_show = ($recsEachPage >= 20 && $recsEachPage <= 200)?$recsEachPage:$num_recs_show;
    }
    if (isset($_GET['applyFilter']) AND $_GET['applyFilter'] == 'apply') {
        $reportgrid->setSQLCriteria($criteria);
    } else {
        $criteria = 'vc.need LIKE \'%konsultasi%\'';
        $criteria .= ' AND (TO_DAYS(vc.checkin_date) = TO_DAYS(\''.date('Y-m-d').'\'))';
        $reportgrid->setSQLCriteria($criteria);
    }
    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, $num_recs_show);

    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo 'function finishAction(v, f){';
    echo 'if(f == 0){';
        echo 'parent.$.post("'.MWB.'reporting/customs/visitor_list_act.php", {data: v}).done(function(d){var r = JSON.parse(d);alert(r.message);alert(r.antrian);}); location.reload(true);';
    echo '}}';
    echo 'function updateStatus(i){';
    
    echo '}';
    
    echo '</script>';
    $filter = !strpos($criteria, 'vc.checkin_date') ? $criteria.' AND DATE(vc.checkin_date) = \''.date('Y-m-d').'\'' : $criteria;
	$xlsquery = 'SELECT vc.antrean AS \''.__('No Antrean').'\','.
        'vc.checkin_date AS \''.__('Tanggal Konsultasi').'\','.
        'vc.member_name AS \''.__('Visitor Name').'\','.
        'if(vc.gender = 1,\'Laki-laki\',\'Perempuan\') AS \''.__('Gender').'\','.
        'vc.institution AS \''.__('Institution').'\','.
        'vc.user_address AS \''.__('Alamat').'\','.
        'vc.user_phone AS \''.__('Phone Number').'\','.
        'vc.user_email AS \''.__('Email').'\','.
        'vc.need AS \''.__('Keperluan').'\','.
        'vc.user_group AS \''.__('Kelompok Pengguna').'\','.
        'IF(vc.isfinished = 1, \'Sudah Konsultasi\', \'Belum Konsultasi\') AS \''.__('Status').'\','.
        'vc.topik AS \''.__('Topik').'\','.
        'vc.pertanyaan AS \''.__('Pertanyaan').'\','.
        'vc.jawaban AS \''.__('Jawaban').'\''.
		' FROM '.$table_spec_export.' WHERE '.$filter.' ORDER BY vc.checkin_date DESC, vc.antrean ASC';
		unset($_SESSION['xlsdata']); 
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "Daftar Pengunjung Konsultasi";

    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
}
