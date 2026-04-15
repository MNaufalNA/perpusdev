<?php
/**
 *
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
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
/* Loan History By Members */

// key to authenticate
define('INDEX_AUTH', '1');

// main system configuration
require '../../../../sysconfig.inc.php';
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

$page_title = 'Laporan Usulan Buku';
$reportView = false;
$num_recs_show = 20;
if (isset($_GET['reportView'])) {
    $reportView = true;
}

if (!$reportView) {
?>
    <!-- filter -->
    <fieldset>
    <div class="per_title">
    	<h2><?php echo __($page_title); ?></h2>
	  </div>
    <div class="infoBox">
    <?php echo __('Report Filter'); ?>
    </div>
    <div class="sub_section">
    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" target="reportView">
    <div id="filterForm">
        <div class="divRow">
            <table>
                <tr>
                    <td>
                        <div class="divRowLabel"><?php echo __('Usulan Buku Sejak'); ?></div>
                            <div class="divRowContent">
                            <?php
                            echo simbio_form_element::dateField('startDate', '2000-01-01');
                            ?>
                        </div>        
                    </td>
                    <td width="10">&nbsp;</td>
                    <td width="10">&nbsp;</td>
                    <td>
                        <div class="divRowLabel"><?php echo __('Usulan Buku Hingga'); ?></div>
                        <div class="divRowContent">
                        <?php
                        echo simbio_form_element::dateField('untilDate', date('Y-m-d'));
                        ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <div style="padding-top: 10px; clear: both;">
    <input type="submit" name="applyFilter" value="<?php echo __('Apply Filter'); ?>" />
    <input type="hidden" name="reportView" value="true" />
    </div>
    </form>
	</div>
    </fieldset>
    <!-- filter end -->
    <!-- <div class="dataListHeader" style="padding: 3px;"><span id="pagingBox"></span></div> -->
    <iframe name="reportView" id="reportView" src="<?php echo $_SERVER['PHP_SELF'].'?reportView=true'; ?>" frameborder="0" style="width: 100%; height: 500px;"></iframe>
<?php
} else {
    ob_start();
    // table spec
    $table_spec = 'setneg_usulanbuku';

    $criteria = '';
    // loan date
    if (isset($_GET['startDate']) AND isset($_GET['untilDate'])) {
        $criteria .= '(TO_DAYS(ub_create_date) BETWEEN TO_DAYS(\''.$_GET['startDate'].'\') AND
            TO_DAYS(\''.$_GET['untilDate'].'\'))';
    }

    $andwhere = empty($criteria) ? '' : ' and '.$criteria;
    // create datagrid
    $reportgrid = new report_datagrid();
    $reportgrid->setSQLColumn('DISTINCT ub_judul AS \''.__('Judul').'\'',
        'ub_pengarang AS \''.__('Pengarang').'\'',
        'ub_edisi AS \''.__('Edisi').'\'',
        'ub_penerbit AS \''.__('Penerbit').'\'',
        'ub_tempat_terbit AS \''.__('Tempat Terbit').'\'',
        'ub_tahun_terbit AS \''.__('Tahun Terbit').'\'', 
        '(select count(ub.ub_judul) from '.$table_spec.' ub where ub.ub_judul = '.__('Judul').$andwhere.') AS \''.__('Jumlah Usulan').'\'',
        'DATE(ub_create_date) AS \''.__('Tanggal Usulan Buku').'\'');
    $reportgrid->setSQLorder(__('Judul').' ASC');
    $reportgrid->setSQLCriteria($criteria);

    // put the result into variables
    echo $reportgrid->createDataGrid($dbs, $table_spec, $num_recs_show);

    echo '<script type="text/javascript">'."\n";
    echo 'parent.$(\'#pagingBox\').html(\''.str_replace(array("\n", "\r", "\t"), '', $reportgrid->paging_set).'\');'."\n";
    echo '</script>';
    $w = empty($criteria) ? '' : ' where '.$criteria;
	$xlsquery = 'select DISTINCT ub_judul as Judul, ub_pengarang as Pengarang, ub_edisi as Edisi, ub_penerbit as Penerbit, ub_tempat_terbit as "Tempat Terbit", ub_tahun_terbit as "Tahun Terbit", ub_tempat_terbit as "Tempat Terbit", ub_tahun_terbit as "Tahun Terbit", (select count(ub.ub_judul) from '.$table_spec.' ub where ub.ub_judul = Judul'.$andwhere.
		') as "Jumlah Usulan", DATE(ub_create_date) as "Tanggal Usulan Buku" FROM '.$table_spec.$w;

		unset($_SESSION['xlsdata']);
		$_SESSION['xlsquery'] = $xlsquery;
		$_SESSION['tblout'] = "Laporan Usulan Buku";

	echo '<div class="s-export"><a href="../xlsoutput.php" class="button">'.__('Export to spreadsheet format').'</a></div>';

    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
}
?>
