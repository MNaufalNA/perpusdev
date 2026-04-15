<?php
/**
 * @Name 	: Oky Desi Aneka
 * @Company	: Isatech Indonesia
 * @Email 	: support@isatechindonesia.com
 *
 * Copyright (C) 2007,2008,2009,2010  Arie Nugraha (dicarve@yahoo.com)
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

/* Bibliography Management section */

// key to authenticate
define('INDEX_AUTH', '1');
// key to get full database access
define('DB_ACCESS', 'fa');

if (!defined('SB')) {
  // main system configuration
  require '../../../sysconfig.inc.php';
  // start the session
  require SB.'admin/default/session.inc.php';
}
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-bibliography');

require SB.'admin/default/session_check.inc.php';
require SIMBIO.'simbio_GUI/table/simbio_table.inc.php';
require SIMBIO.'simbio_GUI/form_maker/simbio_form_table_AJAX.inc.php';
require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
require SIMBIO.'simbio_DB/datagrid/simbio_dbgrid.inc.php';
require SIMBIO.'simbio_DB/simbio_dbop.inc.php';
require SIMBIO.'simbio_FILE/simbio_file_upload.inc.php';
require MDLBS.'system/biblio_indexer.inc.php';

// privileges checking
$can_read = utility::havePrivilege('bibliography', 'r');
$can_write = utility::havePrivilege('bibliography', 'w');

if (!$can_read) {
  die('<div class="errorBox">'.__('You are not authorized to view this section').'</div>');
}
if (isset($_POST['print'])) {
	$action = $_POST['print'];
	$html_str = '<!DOCTYPE html><html><?php 
	header("Content-type: application/vnd.ms-word");
	header("Content-Disposition: attachment;Filename=Wordfile.doc");
	?><head><title>Katalog indeks '.__($action).'</title>
		<style type="text/css">
			* { margin: 0; }
			body { font-family: "Calibri", sans-serif; font-size: 11pt; }
			ol { font-weight: bold; }
			p { font-weight: normal; }
			.center { text-align: center; }
			.left { text-align: left; }
			.right { text-align: right; }
		</style></head><body>';

	if ($action == 'author') {
		$query = $dbs->query('SELECT b.biblio_id, ma.author_name, b.title, b.sor, mp.place_name, mu.publisher_name, b.publish_year, b.collation, b.isbn_issn, b.call_number 
			FROM biblio AS b JOIN biblio_author AS ba ON b.biblio_id = ba.biblio_id
			JOIN mst_author AS ma ON ba.author_id = ma.author_id
			JOIN mst_place AS mp ON b.publish_place_id = mp.place_id
			JOIN mst_publisher AS mu ON b.publisher_id = mu.publisher_id
			GROUP BY b.biblio_id ORDER BY author_name, title');
		
		$html_str .= '<div><ol>';
		while ($row = $query->fetch_assoc()) {
			$author = array();
			$topic = array();
			$item = array();
			$_q = $dbs->query('SELECT ma.author_name 
				FROM biblio as b JOIN biblio_author as ba ON b.biblio_id = ba.biblio_id
				JOIN mst_author as ma ON ba.author_id = ma.author_id
				WHERE b.biblio_id = "'.$row['biblio_id'].'" AND ba.level >= 2');
			while ($a = $_q->fetch_assoc()) {
				$author[] = $a['author_name'];
			}
			$_q = $dbs->query('SELECT mt.topic
				FROM biblio as b JOIN biblio_topic as bt ON b.biblio_id = bt.biblio_id
				JOIN mst_topic as mt ON bt.topic_id = mt.topic_id
				WHERE b.biblio_id = '.$row['biblio_id']);
			while ($a = $_q->fetch_assoc()) {
				$topic[] = $a['topic'];
			}
			$_q = $dbs->query('SELECT i.item_code 
				FROM biblio as b JOIN item as i ON b.biblio_id = i.biblio_id
				WHERE b.biblio_id = '.$row['biblio_id']);
			while ($a = $_q->fetch_assoc()) {
				$item[] = $a['item_code'];
			}

			$html_str .= '<li>'.$row['author_name'].'<ul style="padding-left:5px;"><p>'.$row['title'].', ';
			$html_str .= trim($row['sor']) != '' ? $row['sor'] : '';
			$html_str .= (trim($row['sor']) != '') && (trim(implode(', ', $author)) != '') ? ' / '  : '';
			$html_str .= trim(implode(', ', $author)) != '' ? implode(', ', $author).'. ' : '. ';
			$html_str .= trim($row['place_name']) != '' ? '-- '.$row['place_name'].' : ' : '';
			$html_str .= trim($row['publisher_name']) != '' ? $row['publisher_name'].', ' : '';
			$html_str .= trim($row['publish_year']) != '' ? $row['publish_year'].'.' : '';
			$html_str .= '</p><p>'; 
			$html_str .= trim($row['collation']) != '' ? $row['collation'] : '';
			$html_str .= '</p><br><p>';
			$html_str .= trim($row['isbn_issn']) != '' ? 'ISBN/ISSN '.$row['isbn_issn'] : '';
			$html_str .= '</p><p>';
			if(!empty($topic)){
				$html_str .= '<ol style="font-weight:normal">';
				foreach($topic as $t){
					$html_str .= '<li>'.$t.'</li>';
				}
				$html_str .= '</ol>';
			}
			$html_str .= (trim($row['isbn_issn']) != '') || !empty($topic) ? '</p><br>' : '</p>';
			$html_str .= '<p align="right">'.$row['call_number'].'</p>';
			$html_str .= '<p align="right">'.implode('; ', $item).'</p><br></ul>';
		}
		$html_str .= '</ol></div>';
	} elseif ($action == 'title') {
		$query = $dbs->query('SELECT b.title, ma.author_name
			FROM biblio AS b JOIN biblio_author AS ba ON b.biblio_id = ba.biblio_id
			JOIN mst_author AS ma ON ba.author_id = ma.author_id
			GROUP BY b.biblio_id ORDER BY b.title');
		while ($row = $query->fetch_assoc()) {
			$html_str .= '<p>'.$row['title'].'</p>';
			$html_str .= '<p align="right">'.$row['author_name'].'</p><br>';
		}
	} elseif ($action == 'both') {
		$query = $dbs->query('SELECT ma.author_name, b.title, b.call_number
			FROM biblio AS b JOIN biblio_author AS ba ON b.biblio_id = ba.biblio_id
			JOIN mst_author AS ma ON ba.author_id = ma.author_id
			GROUP BY b.biblio_id ORDER BY ma.author_name, b.title');
		while ($row = $query->fetch_assoc()) {	
			$html_str .= '<p><b>'.$row['author_name'].'.</b> '.$row['title'].'</p>';
			$html_str .= '<p align="right">'.$row['call_number'].'</p><br>';
		}
	} elseif($action == 'subyek'){
		$subyek = array();
		$query = $dbs->query('SELECT b.biblio_id, ma.author_name, b.title, b.sor, mp.place_name, mu.publisher_name, b.publish_year, b.collation, b.isbn_issn, b.call_number 
			FROM biblio AS b JOIN biblio_author AS ba ON b.biblio_id = ba.biblio_id
			JOIN mst_author AS ma ON ba.author_id = ma.author_id
			JOIN mst_place AS mp ON b.publish_place_id = mp.place_id
			JOIN mst_publisher AS mu ON b.publisher_id = mu.publisher_id
			GROUP BY b.biblio_id ORDER BY author_name, title');

		$no = 1;
		while ($row = $query->fetch_assoc()) {
			$topic = array();
			$_q = $dbs->query('SELECT mt.topic
				FROM biblio as b JOIN biblio_topic as bt ON b.biblio_id = bt.biblio_id
				JOIN mst_topic as mt ON bt.topic_id = mt.topic_id
				WHERE b.biblio_id = '.$row['biblio_id']);
				while ($a = $_q->fetch_assoc()) {
					$topic[] = $a['topic'];
				}

			foreach ($topic as $t) {
				$subyek[$t][] = $no;
			}

			$no++;
		}
		$html_str .= '<div>';
		ksort($subyek);
		foreach ($subyek as $index => $arr_no) {
			$html_str .= '<p>'.$index.' '.implode(', ', $arr_no).'</p>';
		}
		$html_str .= '</div>';
	}
	$html_str .= '</body></html>';
	// write to file
	$print_file_name = $action.'_catalog_print_result_'.strtolower(str_replace(' ', '_', $_SESSION['uname'])).'.php';
	$file_write = @file_put_contents(UPLOAD.$print_file_name, $html_str);
	// echo file_get_contents($print_file_name);
	

# And then replacing wordfile.doc with what you need the filename to default to.

	
	echo '<script type="text/javascript" language="Javascript">window.open(\''.SWB.FLS.'/'.$print_file_name.'\');</script>';
}
?>

<fieldset class="menuBox">
<div class="menuBoxInner exportIcon">
	<div class="per_title">
    	<h2><?php echo __('Cetak buku katalog bibliography'); ?></h2>
	</div>
	<div class="infoBox">
    	<?php echo __('Cetak katalog buku bibliography berdasarkan indeks pengarang, judul, dan pengarang dan judul'); ?>
	</div>
</div>
</fieldset>

<?php
$form = new simbio_form_table_AJAX('mainForm', $_SERVER['PHP_SELF'], 'POST');
$form->submit_button_attr = 'name="doPrint" value="'.__('Download').'" class="btn btn-default"';
$form->addRadio('print', 'Cetak katalog berdasarkan indeks', array(
	array('author', __('Author')),
	array('title', __('Title')),
	array('both', __('Author').__(' dan ').__('Title')),
	array('subyek', __('Subyek'))
),'author');
echo $form->printOut();
?>
<!-- <script type="text/javascript" language="Javascript">window.open('http://www.example.com');</script> -->
<!-- 
<!DOCTYPE html>
<html>
<head>
	<title>Katalog bibliography</title>
	<style type="text/css">
		* { margin: 0; }
		body { font-family: sans-serif; font-size: 12pt; }
		ol { font-weight: bold; }
		p { font-weight: normal; margin-left: 0.5cm; }
		.center { text-align: center; }
		.left { text-align: left; }
		.right { text-align: right; }
	</style>
</head>
<body>
<div>
	<ol>
		<li>First author (from mst_author)
			<ul>
				<p>biblio title (from biblio) sor (from biblio) / second author and later (from mst_author). -- Tempat terbit : Penerbit, Tahun terbit.</p>
				<p>Collation (from biblio)</p>
				<p></p>
				<p>ISBN/ISSN (from biblio)</p>
				<p>Topic (from mst_topic muter-muter)</p>
				<p></p>
				<p>Call number</p>
				<p>Kode eksemplar</p>
			</ul>
		</li>
	</ol>
</div>
</body>
</html> -->