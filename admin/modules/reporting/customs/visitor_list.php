<?php
/**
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
        var search = document.querySelector('#need');
        var results = document.querySelector('#needName');
        var templateContent = document.querySelector('#needTemplate').content;
        search.addEventListener('keyup', function handler(event) {
            while (results.children.length) results.removeChild(results.firstChild);
            var inputVal = new RegExp(search.value.trim(), 'i');
            var set = Array.prototype.reduce.call(templateContent.cloneNode(true).children, function searchFilter(frag, item, i) {
                if (inputVal.test(item.textContent) && frag.children.length < 4) frag.appendChild(item);
                return frag;
            }, document.createDocumentFragment());
            results.appendChild(set);
        });

        var gSearch = document.querySelector('#group');
        var gResults = document.querySelector('#groupName');
        var gTemplateContent = document.querySelector('#groupTemplate').content;
        gSearch.addEventListener('keyup', function handler(event) {
            while (gResults.children.length) gResults.removeChild(gResults.firstChild);
            var inputVal = new RegExp(gSearch.value.trim(), 'i');
            var set = Array.prototype.reduce.call(gTemplateContent.cloneNode(true).children, function searchFilter(frag, item, i) {
                if (inputVal.test(item.textContent) && frag.children.length < 4) frag.appendChild(item);
                return frag;
            }, document.createDocumentFragment());
            gResults.appendChild(set);
        });
    })
    </script>
    <!-- filter -->
    <fieldset>
    <div class="per_title">
    	<h2><?php echo __('Visitor List'); ?></h2>
	  </div>
    <div class="infoBox">
    <?php echo __('Report Filter'); ?>
    </div>
    <div class="sub_section">
    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" target="reportView">
    <div id="filterForm">
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Membership Type'); ?></div>
            <div class="divRowContent">
            <?php
            $mtype_q = $dbs->query('SELECT member_type_id, member_type_name FROM mst_member_type');
            $mtype_options = array();
            $mtype_options[] = array('0', __('ALL'));
            $mtype_options[] = array('-1', __('NON-Member visitor'));
            while ($mtype_d = $mtype_q->fetch_row()) {
                $mtype_options[] = array($mtype_d[0], $mtype_d[1]);
            }
            echo simbio_form_element::selectList('member_type', $mtype_options);
            ?>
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
        <!-- =================================================== -->
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Keperluan'); ?></div>
            <div class="divRowContent">
                <template id="needTemplate">
                    <?php
                    $need_name = $dbs->query('SELECT DISTINCT(need) FROM visitor_count');
                    $hasil = array();
                    while ($row = $need_name->fetch_assoc()) {
                        $hasil[] = explode(', ', $row['need']);
                    }
                    $template = array();
                    foreach ($hasil as $key) {
                        if (is_array($key)) {
                            $template = array_merge($template, $key);
                        } else {
                            $template[count($template)] = $key;
                        }
                    }
                    $template = array_unique($template);
                    sort($template);
                    foreach ($template as $key) {
                        echo "<option>".trim($key)."</option>";
                    }
                    ?>
                </template>
                <input type="text" name="need" id="need" value="" style="width: 50%" maxlength="128" list="needName">
                <datalist id="needName"></datalist>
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
            <div class="divRowLabel"><?php echo __('Pendidikan Terakhir'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::selectList('education', array('','SMP/Sederajat','SMA/Sederajat','D3','S1','S2','S3'),''); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Kelompok Pengguna'); ?></div>
            <div class="divRowContent">
                <!-- <template id="groupTemplate">
                    <?php
                    // $group_name = $dbs->query('SELECT DISTINCT(user_group) FROM visitor_count ORDER BY user_group');
                    // $hasil = array();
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
            <div class="divRowLabel"><?php echo __('Address'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::textField('text', 'alamat', '', 'style="width: 50%"'); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Kepuasan'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::selectList('kepuasan', array('','Puas','Tidak puas'), ''); ?>
            </div>
        </div>
        <!-- =================================================== -->
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Visit Date From'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::dateField('startDate', date('Y-m-d')); ?>
            </div>
        </div>
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Visit Date Until'); ?></div>
            <div class="divRowContent">
            <?php echo simbio_form_element::dateField('untilDate', date('Y-m-d')); ?>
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
      <?php $_SESSION["xlsquery"] = ''; $_SESSION["tblout"] = 'Daftar pengunjung';?>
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
    $table_spec = 'visitor_count AS vc
        LEFT JOIN (member AS m LEFT JOIN mst_member_type AS mt ON m.member_type_id=mt.member_type_id)
        ON vc.member_id=m.member_id';

    // create datagrid
    $reportgrid = new report_datagrid();
    $reportgrid->show_print_btn = FALSE;
    $reportgrid->setSQLColumn('IF(vc.member_id IS NOT NULL, vc.member_id, \'NON-MEMBER\')  AS \''.__('Member ID').'\'',
        'vc.member_name AS \''.__('Visitor Name').'\'',
        'if(vc.gender = 1,\'Laki-laki\',\'Perempuan\') AS \''.__('Gender').'\'',
        'vc.institution AS \''.__('Institution').'\'',
        'vc.user_group AS \''.__('Kelompok Pengguna').'\'',
        'vc.need AS \''.__('Keperluan').'\'',
        'IF(mt.member_type_name IS NOT NULL, mt.member_type_name, \'NON-MEMBER\') AS \''.__('Membership Type').'\'',
        'vc.user_phone AS \''.__('Phone Number').'\'',
        'vc.user_email AS \''.__('Email').'\'',
        'vc.user_recent_education AS \''.__('Pendidikan Terakhir').'\'',
        'vc.user_address AS \''.__('Alamat').'\'',
        'IF(vc.kepuasan = 1,\'Puas\',\'Tidak Puas\') AS \''.__('Kepuasan').'\'',
        'vc.pesan AS \''.__('Kesan / Pesan').'\'',
        'vc.checkin_date AS \''.__('Visit Date').'\'',
        'vc.checkin_time AS \''.__('Waktu Kunjungan').'\'',
        'vc.checkout_time AS \''.__('Waktu Kepergian').'\'');
    $reportgrid->setSQLorder('vc.checkin_date DESC, vc.checkin_time DESC');

    // is there any search
    $criteria = 'vc.visitor_id IS NOT NULL ';
    if (isset($_GET['member_type']) AND !empty($_GET['member_type'])) {
        $mtype = $_GET['member_type'];
        if (intval($mtype) < 0) {
            $criteria .= ' AND (vc.member_id IS NULL OR vc.member_id=\'\')';
        } else if (intval($mtype) > 0) {
            $criteria .= ' AND mt.member_type_id='.$mtype;
        }
    }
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
    // ==================================================================
    if (isset($_GET['need']) AND !empty($_GET['need'])) {
        $need = $dbs->escape_string(trim($_GET['need']));
        $criteria .= ' AND vc.need LIKE \'%'.$need.'%\'';
    }
    if (isset($_GET['phone']) AND !empty($_GET['phone'])) {
        $phone = $dbs->escape_string(trim($_GET['phone']));
        $criteria .= ' AND vc.user_phone LIKE \'%'.$phone.'%\'';
    }
    if (isset($_GET['email']) AND !empty($_GET['email'])) {
        $email = $dbs->escape_string(trim($_GET['email']));
        $criteria .= ' AND vc.user_email LIKE \'%'.$email.'%\'';
    }
    if (isset($_GET['education']) AND !empty($_GET['education'])) {
        $education = $dbs->escape_string(trim($_GET['education']));
        $criteria .= ' AND vc.user_recent_education LIKE \'%'.$education.'%\'';
    }
    if (isset($_GET['alamat']) AND !empty($_GET['alamat'])) {
        $alamat = $dbs->escape_string(trim($_GET['alamat']));
        $criteria .= ' AND vc.user_address LIKE \'%'.$alamat.'%\'';
    }
    if (isset($_GET['kepuasan']) AND !empty($_GET['kepuasan'])) {
        $kepuasan = $_GET['kepuasan'] == 'Puas'?1:0;
        $criteria .= ' AND vc.kepuasan = '.$kepuasan;
    }
    if (isset($_GET['group']) AND !empty($_GET['group'])) {
        $group = $dbs->escape_string(trim($_GET['group']));
        $criteria .= ' AND vc.user_group LIKE \'%'.$group.'%\'';
    }
    // ==================================================================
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
        $criteria .= ' AND (TO_DAYS(vc.checkin_date) = TO_DAYS(\''.date('Y-m-d').'\'))';
        $reportgrid->setSQLCriteria($criteria);
    }
    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, $num_recs_show);

    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo '</script>';
	$xlsquery = 'SELECT IF(vc.member_id IS NOT NULL, vc.member_id, \'NON-MEMBER\')  AS \''.__('Member ID').'\','.
        'vc.member_name AS \''.__('Visitor Name').'\','.
        'if(vc.gender = 1,\'Laki-laki\',\'Perempuan\') AS \''.__('Gender').'\','.
        'vc.institution AS \''.__('Institution').'\','.
        'vc.user_group AS \''.__('Kelompok Pengguna').'\','.
        'vc.need AS \''.__('Keperluan').'\','.
        'IF(mt.member_type_name IS NOT NULL, mt.member_type_name, \'NON-MEMBER\') AS \''.__('Membership Type').'\','.
        'vc.user_phone AS \''.__('Phone Number').'\','.
        'vc.user_email AS \''.__('Email').'\','.
        'vc.user_recent_education AS \''.__('Pendidikan Terakhir').'\','.
        'vc.user_address AS \''.__('Alamat').'\','.
        'IF(vc.kepuasan = 1,\'Puas\',\'Tidak Puas\') AS \''.__('Kepuasan').'\','.
        'vc.pesan AS \''.__('Kesan / Pesan').'\','.
        'vc.checkin_date AS \''.__('Visit Date').'\','.
        'vc.checkin_time AS \''.__('Waktu Kunjungan').'\','.
        'vc.checkout_time AS \''.__('Waktu Kepergian').'\''.
		' FROM '.$table_spec.' WHERE '.$criteria. ' ORDER BY vc.checkin_date DESC, vc.checkin_time DESC';

		unset($_SESSION['xlsdata']);
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "Daftar pengunjung";

    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
}
