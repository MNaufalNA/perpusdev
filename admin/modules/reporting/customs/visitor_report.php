<?php
/**
 *
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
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

/* Visitor Report */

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

require SIMBIO.'simbio_GUI/form_maker/simbio_form_element.inc.php';

function generateRandomColors()
{
    @mt_srand((double)microtime()*pow(10, 5));
    $_c = '';
    while(strlen($_c)<6){ $_c .= sprintf("%02X", mt_rand(0, 255)); }
    return $_c;
}

$page_title = 'Library Visitor Report';
$reportView = false;
if (isset($_GET['reportView'])) {
    $reportView = true;
}

if (!$reportView) {
?>
    <!-- filter -->
    <fieldset>
    <div class="per_title">
        <h2><?php echo __('Library Visitor Report'); ?></h2>
    </div>
    <div class="infoBox">
    <?php echo __('Report Filter'); ?>
    </div>
    <div class="sub_section">
    <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>" target="reportView">
    <div id="filterForm">
        <div class="divRow">
            <div class="divRowLabel"><?php echo __('Year'); ?></div>
            <div class="divRowContent">
            <?php
            $current_year = date('Y');
            $year_options = array();
            for ($y = $current_year; $y > 1999; $y--) {
                $year_options[] = array($y, $y);
            }
            echo simbio_form_element::selectList('year', $year_options, $current_year);
            ?>
            </div>
            <!-- Cutomizing add new filter @2017-08-21 -->
            <!-- <div style="display: inline-block; margin-right: 10px">
                <div class="divRowLabel"><?php echo __('Membership Type'); ?></div>
                <div class="divRowContent">
                <?php
                $mtype_q = $dbs->query('SELECT member_type_id, member_type_name FROM mst_member_type');
                $mtype_options = array();
                $mtype_options[] = array('0', __('ALL'));
                while ($mtype_d = $mtype_q->fetch_row()) {
                    $mtype_options[] = array($mtype_d[0], $mtype_d[1]);
                }
                $mtype_options[] = array('nam', 'Bukan member');
                echo simbio_form_element::selectList('member_type', $mtype_options);
                ?>
                </div>
            </div> -->
            <div style="display: inline-block; margin-right: 10px">
                <div class="divRowLabel"><?php echo __('Kelompok pengguna'); ?></div>
                <div class="divRowContent">
                <?php
                /*$mtype_options = array(
                    array('0', __('ALL')),
                    array('Internal User', __('Internal User')),
                    array('Pelaku Usaha', __('Pelaku Usaha')),
                    array('Ahli', __('Ahli')),
                    array('Pemerintah', __('Pemerintah')),
                    array('Mahasiswa', __('Mahasiswa')),
                    array('Pelajar', __('Pelajar')),
                    array('MASTAN', __('MASTAN')),
                    array('LPK', __('LPK')),
                    array('Lain-lain', __('Lain-lain'))
                    );*/
                $kp_options = array();
                $kp_options[] = array('', __('ALL'));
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
                // $kp_options[] = array('Pelaku Usaha', __('Pelaku Usaha')); // -> Umum
                // $kp_options[] = array('Ahli', __('Ahli')); // -> Dosen
                // $kp_options[] = array('Pemerintah', __('Pemerintah')); // -> Pemerintah Pusat
                // $kp_options[] = array('MASTAN', __('MASTAN')); // -> Mastan
        
                echo simbio_form_element::selectList('user_group', $kp_options);
                ?>
                </div>
            </div>
            <!-- End Customizing -->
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
    <iframe name="reportView" id="reportView" src="<?php echo $_SERVER['PHP_SELF'].'?reportView=true'; ?>" frameborder="0" style="width: 100%; height: 500px;"></iframe>
<?php
} else {
    ob_start();
    // months array
    $months['01'] = __('Jan');
    $months['02'] = __('Feb');
    $months['03'] = __('Mar');
    $months['04'] = __('Apr');
    $months['05'] = __('May');
    $months['06'] = __('Jun');
    $months['07'] = __('Jul');
    $months['08'] = __('Aug');
    $months['09'] = __('Sep');
    $months['10'] = __('Oct');
    $months['11'] = __('Nov');
    $months['12'] = __('Dec');

    // table start
    $row_class = 'alterCellPrinted';
    $output = '<table align="center" class="border" style="width: 100%;" cellpadding="3" cellspacing="0">';

    // header
    $output .= '<tr>';
    $output .= '<td class="dataListHeaderPrinted">'.__('Member Type').'</td>';
    foreach ($months as $month_num => $month) {
        $total_month[$month_num] = 0;
        $output .= '<td class="dataListHeaderPrinted">'.$month.'</td>';
    }
    $output .= '</tr>';

    // year
    $selected_year = date('Y');
    if (isset($_GET['year']) AND !empty($_GET['year'])) {
        $selected_year = (integer)$_GET['year'];
    }

    // get member type data from databse
    // unused syntax
    $m_type = array();
    $m_stat = array();
    if (isset($_GET['member_type'])) {
        if (is_numeric($_GET['member_type'])) {
            $_q = $dbs->query("SELECT member_type_id, member_type_name FROM mst_member_type LIMIT 100");
            while ($_d = $_q->fetch_row()) {
                $member_types[$_d[0]] = $_d[1];
                array_push($m_type, $_d[1]);
            }
            if ($_GET['member_type'] == 0) {
                $member_types['nam'] = __('NON-Member Visitor');
                array_push($m_type, __('NON-Member Visitor'));  
            }
        } else {         
            $member_types['nam'] = __('NON-Member Visitor');
            array_push($m_type, __('NON-Member Visitor'));
        }
    } else {
        $_q = $dbs->query("SELECT member_type_id, member_type_name FROM mst_member_type LIMIT 100");
        while ($_d = $_q->fetch_row()) {
            $member_types[$_d[0]] = $_d[1];
            array_push($m_type, $_d[1]);
        }
        $member_types['nam'] = __('NON-Member Visitor');
        array_push($m_type, __('NON-Member Visitor'));
    }
    $selected_member_type = $member_types;
    // end unused syntax
    $u_group = array('Umum','Mastan','UMKM','Agen','Pemerintah Pusat','Pemerintah Daerah','Lembaga Negara','Lembaga Penelitian','Lembaga Pendidikan','Guru', 'Pelajar','Dosen','Mahasiswa','LPK','Internal user');

    $u_stat = array();
    $r = 1;$x = 0;

    // mendapatkan kelompok pengguna yang dipilih
    $filter = '';
    if (isset($_GET['user_group']) && !empty($_GET['user_group'])) {
        $u_group = array($_GET['user_group']);
        // if ($_GET['user_group'] == 'NULL') $filter .= ' AND vc.member_id IS NOT '.$_GET['user_group'];
        // else $filter .= ' AND vc.user_group = "'.$_GET['user_group'].'"';
    }

/**
    if (isset($_GET['member_type']) AND !empty($_GET['member_type'])) {
        // Not a member
        if ($_GET['member_type'] == 'nam') {
            // non member visitor count
            $m_stat[$x] = array();
            $row_class = ($r%2 == 0)?'alterCellPrinted':'alterCellPrinted2';
            $output .= '<tr>';
            $output .= '<td class="'.$row_class.'">'.__('NON-Member Visitor').'</td>'."\n";
            foreach ($months as $month_num => $month) {
                $sql_str = "SELECT COUNT(visitor_id) FROM visitor_count AS vc
                    WHERE (vc.member_id IS NULL OR vc.member_id='') AND vc.checkin_date LIKE '$selected_year-$month_num-%'";
                $visitor_q = $dbs->query($sql_str);
                $visitor_d = $visitor_q->fetch_row();
                if ($visitor_d[0] > 0) {
                    $output .= '<td class="'.$row_class.'"><strong style="font-size: 1.5em;">'.$visitor_d[0].'</strong></td>';
                } else {
                    $output .= '<td class="'.$row_class.'"><span style="color: #ff0000;">'.$visitor_d[0].'</span></td>';
                }
                $total_month[$month_num] += $visitor_d[0];
                array_push($m_stat[$x], $visitor_d[0]);
            }
        } else {
            $id = $_GET['member_type'];
            $member_type = $member_types[$id];
            $output .= $member_type;
            $output .= $_GET['member_type'];
            // count library member visitor each month     
            $row_class = ($r%2 == 0)?'alterCellPrinted':'alterCellPrinted2';
            $output .= '<tr>';
            $output .= '<td class="'.$row_class.'">'.$member_type.'</td>'."\n";
            $m_stat[$x] = array();    
            foreach ($months as $month_num => $month) {
                $sql_str = "SELECT COUNT(visitor_id) FROM visitor_count AS vc
                    INNER JOIN (member AS m LEFT JOIN mst_member_type AS mt ON m.member_type_id=mt.member_type_id) ON m.member_id=vc.member_id
                    WHERE m.member_type_id=$id AND vc.checkin_date LIKE '$selected_year-$month_num-%'";
                $visitor_q = $dbs->query($sql_str);
                $visitor_d = $visitor_q->fetch_row();
                if ($visitor_d[0] > 0) {
                    $output .= '<td class="'.$row_class.'"><strong style="font-size: 1.5em;">'.$visitor_d[0].'</strong></td>';
                } else {
                    $output .= '<td class="'.$row_class.'"><span style="color: #ff0000;">'.$visitor_d[0].'</span></td>';
                }
                $total_month[$month_num] += $visitor_d[0];
                array_push($m_stat[$x], $visitor_d[0]);
            }
        }
        $output .= '</tr>';
        $r++;$x++;
    // End Customizing
    } else {
        
    }
*/    
    // count library member visitor each month
    // foreach ($selected_member_type as $id => $member_type) {
    foreach ($u_group as $group) {
        // unused syntax
        // if (is_numeric($id)) {
        //     $sql_str = "SELECT COUNT(visitor_id) FROM visitor_count AS vc INNER JOIN (member AS m LEFT JOIN mst_member_type AS mt ON m.member_type_id=mt.member_type_id) ON m.member_id=vc.member_id WHERE m.member_type_id=$id $filter";
        // end unused syntax
        // } else {
            $sql_str = "SELECT COUNT(visitor_id) FROM visitor_count AS vc WHERE";
        $sql_str .= ($group == 'Internal User') ? " vc.member_id IS NOT NULL" : " vc.user_group = '$group'" ;            
        $sql_str .= $filter;
        // }
        $row_class = ($r%2 == 0)?'alterCellPrinted':'alterCellPrinted2';
        $output .= '<tr>';
        $output .= '<td class="'.$row_class.'">'.$group.'</td>'."\n";
        $m_stat[$x] = array();    
        foreach ($months as $month_num => $month) {
            $visitor_q = $dbs->query($sql_str." AND vc.checkin_date LIKE '$selected_year-$month_num-%'");
            $visitor_d = $visitor_q->fetch_row();
            if ($visitor_d[0] > 0) {
                $output .= '<td class="'.$row_class.'"><strong style="font-size: 1.5em;">'.$visitor_d[0].'</strong></td>';
            } else {
                $output .= '<td class="'.$row_class.'"><span style="color: #ff0000;">'.$visitor_d[0].'</span></td>';
            }
            $total_month[$month_num] += $visitor_d[0];
            array_push($m_stat[$x], $visitor_d[0]);
        }
        $output .= '</tr>';
        $r++;$x++;
    }

    // total for each month
    $output .= '<tr>';
    $output .= '<td class="dataListHeaderPrinted">'.__('Total visit/month').'</td>';
    foreach ($months as $month_num => $month) {
        $output .= '<td class="dataListHeaderPrinted">'.$total_month[$month_num].'</td>';
    }
    $output .= '</tr>';

    $output .= '</table>';

    // print out
    echo '<div class="printPageInfo">Visitor Count Report for year <strong>'.$selected_year.'</strong> <a class="printReport" onclick="window.print()" href="#">'.__('Print Current Page').'</a></div>'."\n";
    echo '<script src="'.JWB.'chartjs/Chart.min.js"></script>';

    $dataset = array();
    // foreach ($m_type as $key => $value) {
    foreach ($u_group as $key => $value) {
        $fillColor = '#'.generateRandomColors();
        array_push($dataset, array('label' => $value, 'fillColor' => $fillColor, 'data' => $m_stat[$key]));
    }

?>
    <br>
    <canvas id="chart" height="300" width="800">Your browser unsupported canvas element</canvas>
    <div id="lChart" style="padding: 6px 10px; border: 1px solid #ccc; margin: 10px 0;"></div>
    <script type="text/javascript">
        var barData = {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nop', 'Des'],
            datasets: <?php echo json_encode($dataset); ?>
        }
        console.log(barData);
        var ctx = document.getElementById("chart").getContext("2d");
        // ctx.canvas.width = 800;
        // window.innerWidth - 30;
        var chart = new Chart(ctx).Bar(barData, {
            animation: true,
            responsive: true,
            multiTooltipTemplate: "<%= datasetLabel %> - <%= value %>"
        });
        legend(document.getElementById("lChart"), barData);
        function legend(parent, data) {
            parent.className = 'legend';
            var datas = data.hasOwnProperty('datasets') ? data.datasets : data;
        
            datas.forEach(function(d) {
                var title = document.createElement('span');
                title.className = 'title';
                //title.style.background = d.hasOwnProperty('fillColor') ? d.fillColor : d.color;
                var borderColor = d.hasOwnProperty('fillColor') ? d.fillColor : d.color;
                title.style.borderLeft = '20px solid' + borderColor;
                title.style.padding = '0px 5px';
                title.style.margin = '5px';
                title.style.color = '#333';
                parent.appendChild(title);
        
                var text = document.createTextNode(d.label);
                title.appendChild(text);
            });
        }
    </script>
<?php
    echo $output;
    $content = ob_get_clean();
    // include the page template
    require SB.'/admin/'.$sysconf['admin_template']['dir'].'/printed_page_tpl.php';
}
