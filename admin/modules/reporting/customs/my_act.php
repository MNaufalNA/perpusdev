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

$page_title = 'Aktivitas Saya';
$reportView = false;
$num_recs_show = 20;
if (isset($_GET['reportView'])) {
    $reportView = true;
}

if (!$reportView) {
?>
    <script type="text/javascript">
        $(document).ready(function(){
            var search = document.querySelector('#act');
            var results = document.querySelector('#actName');
            var templateContent = document.querySelector('#actTemplate').content;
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
    	<h2><?php echo __('Aktivitas saya'); ?></h2>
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
            <div class="divRowLabel"><?php echo __('Nama Aktivitas'); ?></div>
            <div class="divRowContent">
                <template id="actTemplate">
                    <?php
                    $act_name = $dbs->query('SELECT DISTINCT(activity) FROM staff_log');
                    while ($row = $act_name->fetch_assoc()) {
                        $hasil[] = explode(', ', $row['activity']);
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
                <input type="text" name="act" id="act" value="" style="width: 50%" maxlength="128" list="actName">
                <datalist id="actName"></datalist>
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
    $table_spec = 'staff_log as s JOIN user as u ON s.user_id = u.user_id';
    // SELECT date, activity, title, subject, classification FROM staff_log as s WHERE s.user_id = 1

    // create datagrid
    $reportgrid = new report_datagrid();

    $reportgrid->setSQLorder(__('Date').' DESC');

    // is there any search
    if (array_search(1, $_SESSION['groups']) !== FALSE) {
        $reportgrid->setSQLColumn('s.date AS \''.__('Date').'\'',
            'u.user_id AS \''.__('User ID').'\'',
            'u.realname AS \''.__('Nama Pustakawan').'\'',
            's.activity AS \''.__('Aktivitas').'\'', 
            's.title AS \''.__('Title').'\'', 
            's.subject AS \''.__('Subject').'\'',
            's.classification AS \''.__('Classification').'\'');
        $criteria = '';
    } else {
        $reportgrid->setSQLColumn('s.date AS \''.__('Date').'\'',
            's.activity AS \''.__('Aktivitas').'\'', 
            's.title AS \''.__('Title').'\'', 
            's.subject AS \''.__('Subject').'\'',
            's.classification AS \''.__('Classification').'\'');
        $criteria = 's.user_id = '.$_SESSION['uid'];
    }
    /**
    if (isset($_GET['id_name']) AND !empty($_GET['id_name'])) {
        $id_name = $dbs->escape_string($_GET['id_name']);
        $criteria .= ' AND (vc.member_id LIKE \'%'.$id_name.'%\' OR vc.member_name LIKE \'%'.$id_name.'%\')';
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
        $alamat = $dbs->escape_string(trim($_GET['group']));
        $criteria .= ' AND vc.user_group LIKE \'%'.$group.'%\'';
    }
    */
    // activity date
    if (isset($_GET['startDate']) AND isset($_GET['untilDate'])) {
        $criteria .= ' AND (TO_DAYS(date) BETWEEN TO_DAYS(\''.$_GET['startDate'].'\') AND
            TO_DAYS(\''.$_GET['untilDate'].'\'))';
    }

    if (isset($_GET['act']) AND !empty($_GET['act'])) {
        $act = $dbs->escape_string(trim($_GET['act']));
        $criteria .= ' AND activity LIKE \'%'.$act.'%\'';
    }
    
    if (isset($_GET['recsEachPage'])) {
        $recsEachPage = (integer)$_GET['recsEachPage'];
        $num_recs_show = ($recsEachPage >= 20 && $recsEachPage <= 200)?$recsEachPage:$num_recs_show;
    }

    // if (isset($_GET['applyFilter']) AND $_GET['applyFilter'] == 'apply') {
        $reportgrid->setSQLCriteria($criteria);
    // }
    
    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, $num_recs_show);

    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo '</script>';
	$xlsquery = 'SELECT date AS \''.__('Date').'\','.
        'activity AS \''.__('Aktivitas').'\','.
        'title AS \''.__('Title').'\','.
        'subject AS \''.__('Subject').'\','.
        'classification AS \''.__('Classification').'\''.
		' FROM '.$table_spec.' WHERE '.$criteria;

		unset($_SESSION['xlsdata']); 
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "Daftar pengunjung";

    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
}