<?php
/**
 * Copyright (C) 2014 Arie Nugraha (dicarve@yahoo.com), Hendro Wicaksono (hendrowicaksono@yahoo.com)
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

// be sure that this file not accessed directly
if (!defined('INDEX_AUTH')) {
  die("can not access this file directly");
} elseif (INDEX_AUTH != 1) {
  die("can not access this file directly");
}
// Image galery
if (isset($_GET['photo']) && isset($_GET['fname'])) {
  $file = SB.'files/photo/'.$_GET['fname'];
  if (file_exists($file)) {
    $file_loc_url = SWB.'files/photo/'.$_GET['fname'];    
    $file_mime_type = mime_content_type($file);    
    if (preg_match('@(image)/.+@i', $file_mime_type)) {
      header('Content-Disposition: inline; filename="'.basename($file).'"');
      header('Content-Type: '.$file_mime_type);
      // echo $file_loc_url;
      readfile($file);
      // exit();
    } else {
      echo "string";
    }
  } else {
    die('<div class="errorBox">File Not Found!</div>');
  }
}
/* File Viewer */
elseif(isset($_GET['artikel']) && $_GET['artikel'] == 1 && isset($_GET['fname'])){
	$file = SB.'files/artikel/'.$_GET['fname'];
	if(file_exists($file)){
		$file_loc_url = SWB.'files/artikel/'.$_GET['fname'];
		$file_mime_type = mime_content_type($file);
		if ($file_mime_type == 'application/pdf') {
			  if ($sysconf['pdf']['viewer'] == 'pdfjs') {
				require './js/pdfjs/viewer.php';
				exit();
			  }
		  } else if (preg_match('@(image)/.+@i', $file_mime_type)) {
			header('Content-Disposition: inline; filename="'.basename($file).'"');
			header('Content-Type: '.$file_mime_type);
			readfile($file_loc_url);
			exit();
		  }
	}else{
		die('<div class="errorBox">File Not Found!</div>');
	}
}else{
// get file ID
$fileID = isset($_GET['fid'])?(integer)$_GET['fid']:0;
// get biblioID
$biblioID = isset($_GET['bid'])?(integer)$_GET['bid']:0;

// query file to database
$sql_q = 'SELECT att.*, f.* FROM biblio_attachment AS att
  LEFT JOIN files AS f ON att.file_id=f.file_id
  WHERE att.file_id='.$fileID.' AND att.biblio_id='.$biblioID.' AND att.access_type=\'public\'';

$file_q = $dbs->query($sql_q);
$file_d = $file_q->fetch_assoc();

if ($file_q->num_rows > 0) {
    $file_loc_url = SWB.'repository/'.( $file_d['file_dir']?$file_d['file_dir'].'/':'' ).$file_d['file_name'];
    $file_loc = REPOBS.( $file_d['file_dir']?$file_d['file_dir'].'/':'' ).$file_d['file_name'];
    if (file_exists($file_loc)) {
      // check access limit
      if ($file_d['access_limit']) {
          if (utility::isMemberLogin()) {
              $allowed_mem_types = @unserialize($file_d['access_limit']);
              if (!in_array($_SESSION['m_member_type_id'], $allowed_mem_types)) {
                # Access to file restricted
                # Member logged in but doesnt have privilege to download
                header("location:index.php");
                exit();
              }
          } else {
            header("location:index.php");
            exit();
          }
      }

      if ($file_d['mime_type'] == 'application/pdf') {
          if ($sysconf['pdf']['viewer'] == 'pdfjs') {
             //header('Location: ./repository/viewer.php?file='.$file_d['file_name'].'#magazineMode=true');
            require './js/pdfjs/viewer.php';
            exit();
          }
      } else if (preg_match('@(image)/.+@i', $file_d['mime_type'])) {
        header('Content-Disposition: inline; filename="'.basename($file_loc).'"');
        header('Content-Type: '.$file_d['mime_type']);
        readfile($file_loc);
        exit();
      }
    }
    exit();
} else {
  die('<div class="errorBox">File Not Found!</div>');
}
}
exit();
