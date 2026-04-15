<?php
	/**
	 * Hit Counter Footer
	 * @create 	2016-04-04
	 * @author  haniefhan@gmail.com
	 *
	 * log
	 * 2016-04-04	initialize, add hit counter all, online visit, online member, hit monthly, hit yearly
	 */

	// table info
	$hit_table = 'setneg_hit';
	$active_guest_table = 'setneg_active_guests';
	$active_member_table = 'setneg_active_members';
	// $visitor_table = 'visitor_web';

	// hit counter variable
	$hit_counter_total	= 0;
	$online_visit 		= 0;
	$online_member 		= 0;
	$hit_today			= 0;
	$hit_weekly			= 0;
	$hit_monthly		= 0;
	$hit_yearly			= 0;
	// $visitor_total		= 0;

	// date variable
	$date_now = date('Y-m-d');
	$month_now = date('m');
	$year_now = date('Y');

	// hit counter total
	$link = $dbs->query("SELECT SUM(`hit`) as total FROM `".$hit_table."`");
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$hit_counter_total = $hit['total'];
	}

	// hit counter today
	$link = $dbs->query("SELECT SUM(`hit`) as total FROM `".$hit_table."` WHERE `hit_date` = '".$date_now."'");
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$hit_today = $hit['total'];
	}

	// hit counter weekly
	$link = $dbs->query("SELECT SUM(`hit`) as total FROM `".$hit_table."` WHERE YEARWEEK(`hit_date`, 1) = YEARWEEK('".$date_now."', 1)");
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$hit_weekly = $hit['total'];
	}

	// hit counter monthly
	$link = $dbs->query("SELECT SUM(`hit`) as total FROM `".$hit_table."` WHERE YEAR(`hit_date`) = ".$year_now." AND MONTH(`hit_date`) = ".$month_now);
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$hit_monthly = $hit['total'];
	}

	// hit counter monthly
	$link = $dbs->query("SELECT SUM(`hit`) as total FROM `".$hit_table."` WHERE YEAR(`hit_date`) = ".$year_now);
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$hit_yearly = $hit['total'];
	}

	// unique visitor total yearly
	/*$link = $dbs->query("SELECT COUNT(`ip`) as total FROM `".$visitor_table."` WHERE YEAR(`access_date`) = ".$year_now);
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$visitor_total = $hit['total'];
	}*/

	// guest info
	$ip = $_SERVER['REMOTE_ADDR'];
	$active_time = 30 * 60; // minute
	$timestamp = time();

	// check expired and delete non active guest
	$dbs->query("DELETE FROM `".$active_guest_table."` WHERE `expired` < ".$timestamp);

	$link = $dbs->query("SELECT * FROM `".$active_guest_table."` WHERE `ip` = '".$ip."'");
	$num_rows = $link->num_rows;
	if (!$num_rows){
		$dbs->query("INSERT INTO `".$active_guest_table.	"` (`ip`, `timestamp`, `expired`) VALUES ('".$ip."', ".$timestamp.", ".($timestamp+$active_time).")");
	}else{
		$dbs->query("UPDATE `".$active_guest_table."` SET `timestamp` = ".$timestamp.", `expired` = ".($timestamp+$active_time)." WHERE `ip` = '".$ip."'");
	}

	// online guest
	$link = $dbs->query("SELECT COUNT(`ip`) as total FROM `".$active_guest_table."`");
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$online_visit = $hit['total'];
	}

	// online member
	$link = $dbs->query("SELECT COUNT(`member_id`) as total FROM `".$active_member_table."`");
	if ($num_rows = $link->num_rows){
		$hit = $link->fetch_assoc();
		$online_member = $hit['total'];
	}

	// renew active member
	if(isset($_SESSION['mid'])){
		$dbs->query("UPDATE setneg_active_members SET log_online = '".date('Y-m-d H:i:s')."' WHERE member_id = '".$_SESSION['mid']."'");
	}

	//remove inactive user (no activity within 120 minutes)
	$dbs->query("DELETE FROM setneg_active_members WHERE (SELECT (log_online + INTERVAL '120' MINUTE) < '".date('Y-m-d H:i:s')."' )");

// #end of hit counter footer
?>

<?php
	/**
	 * Hit Counter Footer 2 - Pie Chart
	 * @create 	2016-01-12
	 * @author  haniefhan@gmail.com
	 *
	 * log
	 * 2016-12-01	add pie chart hit counter per year
	 */
	
	function generateChartHit($dbs){
		$link = $dbs->query("SELECT MONTH(`hit_date`) as bulan, YEAR(`hit_date`) as tahun, SUM(`hit`) as jumlah FROM `setneg_hit` WHERE YEAR(`hit_date`) = '".date('Y')."' GROUP BY bulan, tahun ORDER BY bulan ASC");
		$html = '';
		$indo_month = array(
			'', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
			);
		if ($num_rows = $link->num_rows){
			$arr_data = array();
			for ($i=1; $i <= 12; $i++) { 
				$arr_data[$i] = 0;
			}

			while ($hit = $link->fetch_assoc()) {
				$arr_data[$hit['bulan']] = $hit['jumlah'];
			}
			
			$html .= '<script type="text/javascript" src="'.JWB.'loader.js"></script>';
			$html .= '<script type="text/javascript">';
			$html .= 'google.charts.load("current", {packages:["corechart","bar"]});';
			$html .= 'google.charts.setOnLoadCallback(drawChart);';
			$html .= 'function drawChart() {';
			$html .= 'var data = google.visualization.arrayToDataTable([';
			$html .= "['Bulan', 'Jumlah', { role: 'style' }],";

			$colors = array('',
				'#3366CC', '#DC3912', '#FF9900', '#109618', '#990099', '#0099C6', 
				'#0099C6', '#DD4477', '#66AA00', '#B82E2E', '#316395', '#994499'
				);
			foreach ($arr_data as $i => $hit) {
				$html .= "['".$indo_month[$i]."', ".$hit.", '".$colors[$i]."'], ";
			}
			// while ($hit = $link->fetch_assoc()) {
			// $html .= "			['".$indo_month[$hit['bulan']]."', ".$hit['jumlah']."], ";
			// }

			$html .= ']);';
			$html .= 'var options = {';
			$html .= "hAxis:{title:'Total',minValue:0},";
			$html .= "vAxis:{title:'Bulan'},";
			$html .= "backgroundColor: '#f2f4f5',";
			$html .= "legend: { position: 'none' }";
			// $html .= "hAxis:{title:'Total',minValue:0},";
			// $html .= "vAxis:{title:'Bulan'},";
			// $html .= "chartArea:{left:60,top:10,width:'100%',height:'100%'}, ";
			// $html .= "backgroundColor: '#f2f4f5',";
			$html .= "};";
			$html .= "var chart = new google.visualization.BarChart(document.getElementById('piechart_hit'));";
			$html .= "chart.draw(data, options);";
			$html .= "}";
			$html .= "</script>";
			// $html .= '<center><b>Hasil Polling</b></center>';
			// $html .= '<span style="font-size:12px">'.$poll['soal_polling'].'?</span><br/>';
			$html .= "<div id='piechart_hit' style='width: 100%; height: 100%;'></div>";
		}

		return $html;
	}
?>

<?php
	/**
	 * Polling Footer
	 * @create 	2016-04-04
	 * @author  haniefhan@gmail.com
	 *
	 * log
	 * 2016-04-04	initialize, add hit counter all, online visit, online member, hit monthly, hit yearly
	 * 2016-12-05	add polling filter by IP per day
	 */

	$polling_table 		= 'setneg_polling';
	$polling_table_ip 	= 'setneg_polling_ip';

	function checkPolling($dbs = '', $polling_table_ip = '', $ip = ''){
		// if($ip == '::1') $ip = '127.0.0.1';
		$check = $dbs->query("SELECT * FROM `".$polling_table_ip."` WHERE `date` = CURDATE() AND `ip` = '".$ip."' LIMIT 1");
		return $check->num_rows;
	}

	function generatePollingChart($dbs, $polling_table = ''){
		$html  = '';
		$total = 0;
		$poll  = $dbs->query('SELECT * FROM `'.$polling_table.'` WHERE status_polling = 1 LIMIT 1');
		$poll  = $poll->fetch_assoc();

		$html .= '<script type="text/javascript" src="'.JWB.'loader.js"></script>';
		$html .= '<script type="text/javascript">';
		$html .= '	google.charts.load("current", {packages:["corechart"]});';
		$html .= '	google.charts.setOnLoadCallback(drawChart);';
		$html .= '	function drawChart() {';
		$html .= '		var data = google.visualization.arrayToDataTable([';
		$html .= "			['Jawaban', 'Jumlah'],";
		for ($i=1; $i <= 4; $i++) { 
			$html .= "			['".$poll['pil'.$i.'_polling']."', ".$poll['jwb'.$i.'_polling']."], ";
			$total += $poll['jwb'.$i.'_polling'];
		}
		$html .= '		]);';
		$html .= '		var options = {';
		// $html .= "			title: 'Hasil Polling',";
		// $html .= "			legend: {position: 'bottom', alignment : 'center', textStyle: {color: 'white'}, maxLines:1},";
		$html .= "			legend: 'none',";
		$html .= "			chartArea:{top:0, width:'100%',height:'100%'}, "; // top:0,left:0
		// $html .= "			tooltip:{isHtml:true}, ";
		// $html .= "			is3D: true,";
		$html .= "			backgroundColor: '#1e2a64',";
		$html .= '		};';
		$html .= "		var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));";
		$html .= "		chart.draw(data, options);";
		$html .= "	}";
		$html .= '</script>';
		// $html .= '<center><b>Hasil Polling</b></center>';
		// $html .= '<span style="font-size:12px">'.$poll['soal_polling'].'?</span><br/>';
		$html .= '<div id="piechart_3d" style="width: 100%; height: 100%;"></div>';
		$html .= '<center><b>Total Vote : '.$total.'</b></center>';

		return $html;
	}

	function generatePolling($dbs, $polling_table = '', $polling_table_ip = '', $post = array()){
		$html = '';
		$id_polling = 0;

		$polling = $dbs->query('SELECT * FROM `'.$polling_table.'` WHERE status_polling = 1 LIMIT 1'); 
		if ($num_rows = $polling->num_rows){
			$html .= '<form action="" method="POST">';
			while ($p = $polling->fetch_assoc()){
				$html .= '<table style="width:100%;">';
				$html .= '    <tr>';
				$html .= '        <td style="width:60%;vertical-align:top;">';
				$html .= '            <p>'.$p['soal_polling'].'?</p>';
				$html .= '            <ul class="footer_list">';
				for ($i=1; $i <=4 ; $i++) { 
					$html .= '	          <li><input type="radio" value="'.$i.'" name="poll">&nbsp;'.$p['pil'.$i.'_polling'].'</li>';
				}
				$html .= '            </ul>';
				$html .= '            <input type="hidden" name="id_polling" value="'.$p['id_polling'].'">';
				$html .= '            <input type="submit" value="Kirim" id="submit">';
				$html .= '        </td>';
				$html .= '        <td style="width:40%;vertical-align:top;">';
				$html .= generatePollingChart($dbs, $polling_table);
				$html .= '        </td>';
				$html .= '    </tr>';
				$html .= '</table>';
			}
			$html .= '</form>';
			$id_polling = $p['id_polling'];
		}

		$ip = $_SERVER['REMOTE_ADDR'];
		// $check = checkPolling($dbs, $polling_table_ip, $ip);
		$check = false;
		
		if(!empty($post) && !$check && isset($post['id_polling'])){
			$id_polling = $post['id_polling'];
			if(isset($post['poll'])){
				$poll 		= $post['poll'];
				$field 		= "jwb".$poll."_polling";

				$dbs->query("UPDATE `".$polling_table."` SET `".$field."` = `".$field."` + 1 WHERE `id_polling` = ".$id_polling." ");	
				$dbs->query("INSERT INTO `".$polling_table_ip."` (`id_polling`, `date`, `ip`, `poll`) VALUES ('".$id_polling."', '".date('Y-m-d')."', '".$ip."','".$poll."')");
				$check = checkPolling($dbs, $polling_table_ip, $ip);
			}
		}

		if($check){
			$html = 'Terima kasih, anda telah melakukan polling.';
		}
		
		// $total 		= 0;
		// $poll = $dbs->query('SELECT * FROM `'.$polling_table.'` WHERE status_polling = 1 LIMIT 1');
		// $poll = $poll->fetch_assoc();

		// $html .= '<script type="text/javascript" src="'.JWB.'loader.js"></script>';
		// $html .= '<script type="text/javascript">';
		// $html .= '	google.charts.load("current", {packages:["corechart"]});';
		// $html .= '	google.charts.setOnLoadCallback(drawChart);';
		// $html .= '	function drawChart() {';
		// $html .= '		var data = google.visualization.arrayToDataTable([';
		// $html .= "			['Jawaban', 'Jumlah'],";
		// for ($i=1; $i <= 4; $i++) { 
		// 	$html .= "			['".$poll['pil'.$i.'_polling']."', ".$poll['jwb'.$i.'_polling']."], ";
		// 	$total += $poll['jwb'.$i.'_polling'];
		// }
		// $html .= '		]);';
		// $html .= '		var options = {';
		// // $html .= "			title: 'Hasil Polling',";
		// $html .= "			legend: {position: 'left', alignment : 'end', textStyle: {color: 'white'}, maxLines:1},";
		// // $html .= "			legend: 'none',";
		// $html .= "			chartArea:{left:0,top:0,width:'100%',height:'100%'}, ";
		// // $html .= "			tooltip:{isHtml:true}, ";
		// // $html .= "			is3D: true,";
		// $html .= "			backgroundColor: '#1e2a64',";
		// $html .= '		};';
		// $html .= "		var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));";
		// $html .= "		chart.draw(data, options);";
		// $html .= "	}";
		// $html .= '</script>';
		// // $html .= '<center><b>Hasil Polling</b></center>';
		// // $html .= '<span style="font-size:12px">'.$poll['soal_polling'].'?</span><br/>';
		// $html .= '<div id="piechart_3d" style="width: 100%; height: 100%;"></div>';
		// $html .= '<center><b>Total Vote : '.$total.'</b></center>';
		
		return $html;
	}

?>
<style type="text/css">
	div.footer{
		background-color: #1e2a64;
	}
	div.footer h3{
		color: white;
		text-transform: uppercase;
		font-weight: bold;
	}
	div.footer div{
		color: white;
	}
	div.footer ul#link_terkait{
		padding-left: 15px;
		border-left: 1px solid white;
	}
	div.footer p, div.footer ul#link_terkait li a, div.footer table.table_working_hours tr td, div.copy p, div.copy p a{
		color: white;
	}
	div.footer input#submit{
		color: black;
		background-color: white;
	}
	table.table_working_hours tr td{
		padding:0px;
	}
	div.copy{
		margin:0px;
		padding:20px 0px 10px 0px;
		background-color: #050d32;
		bottom: 0px;
	}
</style>
<div class="footer">
	<div class="container">
		<div class="col-md-12 grid_4">
			<img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/logo-perpus-white.png" style="height: 70px;">
			&nbsp;&nbsp;
			<img src="<?php echo CURRENT_TEMPLATE_DIR; ?>images/logo_putih.png" style="height: 45px;">
			<hr>
		</div>
		<div class="col-md-3 grid_4">
			<h3>Alamat Lokasi</h3>
			Badan Standardisasi Nasional<br/>
			Gedung I BPPT, Lantai Dasar dan Mezzanine<br/>
			Jalan M.H. Thamrin 8, Kebon Sirih, Jakarta<br/>
			Indonesia - 10340<br/>
			T: +6221 3917300 | F: +6221 3917527<br/>
			E: perpustakaan@bsn.go.id
		</div>
		<div class="col-md-3 grid_4">
			<h3>Link Terkait</h3>
			<ul class="footer_list" id="link_terkait">
				<?php 
					$link = $dbs->query('SELECT * FROM setneg_link WHERE ispublish = 1 ORDER BY link_id'); 
					if ($num_rows = $link->num_rows) :
						while ($l = $link->fetch_assoc()) : ?>
						<li><a href="<?php echo $l['link_alamat']; ?>" target="_blank"><?php echo $l['link_judul']; ?></a></li>
						<?php endwhile; 
					endif;
				?>
			</ul>
		</div>
		<div class="col-md-3 grid_4">
		   <h3>Polling</h3>
		   <?php echo generatePolling($dbs, $polling_table, $polling_table_ip, $_POST); ?>
		</div>
		<!-- <div class="col-md-3 grid_4">
		   <h3>Jam Layanan</h3>
			 <table class="table_working_hours">
	        	<tbody>
	        		<tr class="opened_1">
						<td class="day_label">Senin - Jumat</td>
						<td class="day_value">08:00 - 15.00 WIB</td>
					</tr>
			    </tbody>
			</table>
        </div> -->
        <div class="col-md-3 grid_4">
		   <h3>Statistik Website</h3>	
		   <table class="table_working_hours">
	        	<tbody>
	        		<tr class="opened">
						<td class="day_label">Total hit</td>
						<td class="day_value"><?php echo $hit_counter_total ?></td>
					</tr>
					<!-- <tr class="opened">
						<td class="day_label">Visitor (<?php // echo $year_now ?>)</td>
						<td class="day_value"><?php // echo $visitor_total; ?></td>
					</tr> -->
				    <tr class="opened">
						<td class="day_label">Pengunjung online</td>
						<td class="day_value"><?php echo $online_visit ?></td>
					</tr>
				    <tr class="opened">
						<td class="day_label">Member online</td>
						<td class="day_value"><?php echo $online_member ?></td>
					</tr>
					<tr class="opened">
						<td class="day_label">Hari ini</td>
						<td class="day_value"><?php echo $hit_today ?></td>
					</tr>
					<tr class="opened">
						<td class="day_label">Minggu ini</td>
						<td class="day_value"><?php echo $hit_weekly ?></td>
					</tr>
				    <tr class="opened">
						<td class="day_label">Bulan ini</td>
						<td class="day_value"><?php echo $hit_monthly ?></td>
					</tr>
				    <tr class="opened">
						<td class="day_label">Tahun ini</td>
						<td class="day_value"><?php echo $hit_yearly ?></td>
					</tr>
			    </tbody>
			</table>
			<div class="clearfix">&nbsp;</div>
			<!-- <h3>Statistik Website Tahun <?php echo date('Y') ?></h3>
			<?php // echo generateChartHit($dbs); ?> -->
			<ul class="social-nav icons_2 clearfix">
				<?php 
						$sosmed = $dbs->query('SELECT * FROM setneg_sosialmedia WHERE ispublish = 1 ORDER BY sm_type'); 
						if ($num_rows = $sosmed->num_rows) :
							while ($sos = $sosmed->fetch_assoc()) :
				?>
                <li><a href="<?php echo 'http://'.$sos['sm_link']; ?>" class="<?php echo $sos['sm_type']; ?>" target="_blank"><i class="fa fa-<?php echo $sos['sm_type']; ?>"></i></a></li>
                
				<?php endwhile; endif; ?>
            </ul>
            <!-- <div class="clearfix">&nbsp;</div>
            <h3>Histats</h3> -->
            <!-- Histats.com  (div with counter) -->
            <div id="histats_counter"></div>
		</div>
		<div class="clearfix"> </div>
	</div>
</div>
<div class="copy">
	<p>&copy; 2019 Perpustakaan BSN. All Rights Reserved.<br>Powered by <a href="http://slims.web.id" target="_blank">SLiMS</a>.</p>
</div>
<!-- <script src="js/jquery.countdown.js"></script> -->
<script src="<?php echo CURRENT_TEMPLATE_DIR; ?>js/script.js"></script>
<!-- Histats.com  START  (aync)-->
<!-- <script type="text/javascript">var _Hasync= _Hasync|| [];
_Hasync.push(['Histats.start', '1,4225699,4,25,200,40,00010000']);
_Hasync.push(['Histats.fasi', '1']);
_Hasync.push(['Histats.track_hits', '']);
(function() {
var hs = document.createElement('script'); hs.type = 'text/javascript'; hs.async = true;
hs.src = ('//s10.histats.com/js15_as.js');
(document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(hs);
})();</script>
<noscript><a href="/" target="_blank"><img  src="//sstatic1.histats.com/0.gif?4225699&101" alt="" border="0"></a></noscript> -->
<!-- Histats.com  END  -->
</body>
</html>