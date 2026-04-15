<?php
/**
 * Content class
 * Class for showing content from database
 *
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com), Hendro Wicaksono (hendrowicaksono@yahoo.com)
 * Modified for setneg template requirements by Aprilia Agung Nugroho (c0jack@outlook.com)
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

// be sure that this file not accessed directly
if (!defined('INDEX_AUTH')) {
    die("can not access this file directly");
} elseif (INDEX_AUTH != 1) {
    die("can not access this file directly");
}

class Content
{
    public $strip_html = false;
    public $allowed_tags = null;

    public static function createSummary($text, $max_chars = 500)
    {
        $summary = strip_tags($text);
        // $summary = substr($summary, 0, $max_chars);

        // making sure substr finishes on a word
        if (preg_match('/^.{1,'.$max_chars.'}\b/s', $summary, $match)) {
            $summary= $match[0];
        }
        
        return $summary;
    }
	    
    public function getContents($obj_db, $max_each_page = 10, &$total, $search_query = '')
    {
        global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		if($_GET['p'] == 'news'){
			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_berita LEFT JOIN user ON setneg_berita.berita_create_by = user.user_id WHERE ispublish = 1";
		}elseif($_GET['p'] == 'agenda'){
			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_agenda LEFT JOIN user ON setneg_agenda.agenda_create_by = user.user_id WHERE ispublish = 1";
		}elseif($_GET['p'] == 'article'){
			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_artikel LEFT JOIN user ON setneg_artikel.artikel_create_by = user.user_id WHERE ispublish = 1";
		}elseif($_GET['p'] == 'kotaksaran'){
			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_kotaksaran LEFT JOIN user ON setneg_kotaksaran.ks_tanggapan_by = user.user_id WHERE ispublish = 1";
		}elseif($_GET['p'] == 'usulbuku'){
			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_usulanbuku WHERE ispublish = 1 AND ub_create_by = '".$_SESSION['mid']."'";
		}elseif($_GET['p'] == 'book' OR $_GET['p'] == 'repobuku' OR $_GET['p'] == 'repomajalah' OR $_GET['p'] == 'repoprosiding' OR $_GET['p'] == 'repobsnweekly' OR $_GET['p'] == 'repolaporankinerja' OR $_GET['p'] == 'repolaporanpenelitian' OR $_GET['p'] == 'reposkripsi' OR $_GET['p'] == 'repopublikasilain'){

            $ct = 0;
            if($_GET['p'] == 'book') $ct = 0;
            else if($_GET['p'] == 'repobuku') $ct = 2;
            else if($_GET['p'] == 'repomajalah') $ct = 3;
            else if($_GET['p'] == 'repoprosiding') $ct = 4;
            else if($_GET['p'] == 'repobsnweekly') $ct = 5;
            else if($_GET['p'] == 'repolaporankinerja') $ct = 6;
            else if($_GET['p'] == 'repolaporanpenelitian') $ct = 7;
            else if($_GET['p'] == 'reposkripsi') $ct = 8;
            else if($_GET['p'] == 'repopublikasilain') $ct = 9;

			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS b.biblio_id, b.title, mp.publisher_name, b.publish_year, b.image, b.isbn_issn, GROUP_CONCAT(DISTINCT ma.author_name SEPARATOR ', ') author_names, GROUP_CONCAT(DISTINCT mt.topic SEPARATOR ', ') topics FROM biblio b
            LEFT JOIN biblio_author ba ON b.biblio_id = ba.biblio_id
            LEFT JOIN mst_author ma ON ba.author_id = ma.author_id
            LEFT JOIN biblio_topic bt ON b.biblio_id = bt.biblio_id
            LEFT JOIN mst_topic mt ON bt.topic_id = mt.topic_id
            LEFT JOIN mst_publisher mp ON mp.publisher_id = b.publisher_id 
            LEFT JOIN mst_gmd mg ON b.gmd_id = mg.gmd_id 
            WHERE opac_hide = 0 AND collection_type=".$ct;
		}elseif($_GET['p'] == 'ebook'){
			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio b LEFT JOIN mst_publisher mp ON mp.publisher_id = b.publisher_id WHERE opac_hide = 0 AND collection_type=1";
		}else{
			$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM content WHERE is_news=1";
		}
        
        if ($search_query) {
            $search_query = $obj_db->escape_string(trim($search_query));
            if($_GET['p'] == 'news'){
                $_sql_content .= " AND MATCH(`berita_judul`, `berita_sinopsis`, `berita_detail`) AGAINST('$search_query' IN BOOLEAN MODE)";  
            }elseif($_GET['p'] == 'agenda'){
                $_sql_content .= " AND MATCH(`agenda_judul`, `agenda_detail`) AGAINST('$search_query' IN BOOLEAN MODE)";  
            }elseif($_GET['p'] == 'article'){
                $_sql_content .= " AND MATCH(`artikel_judul`, `artikel_sinopsis`, `artikel_detail`) AGAINST('$search_query' IN BOOLEAN MODE)";  
            }elseif($_GET['p'] == 'book' OR $_GET['p'] == 'repobuku' OR $_GET['p'] == 'repomajalah' OR $_GET['p'] == 'repoprosiding' OR $_GET['p'] == 'repobsnweekly' OR $_GET['p'] == 'repolaporankinerja' OR $_GET['p'] == 'repolaporanpenelitian' OR $_GET['p'] == 'reposkripsi' OR $_GET['p'] == 'repopublikasilain'){
                // $_sql_content .= " AND MATCH(`title`) AGAINST('$search_query' IN BOOLEAN MODE)";  
                
                // if(strpos($search_query, '&') === false){
                //     $_sql_content .= " AND MATCH(`title`) AGAINST('$search_query' IN BOOLEAN MODE)";
                // }else{
                    $available_param = array('title', 'author', 'subject', 'isbn', 'gmd');

                    parse_str($search_query, $sqs);
                    foreach ($sqs as $i => $v) {
                        if(in_array($i, $available_param)){
                            $match = '';
                            if($i == 'title') $match = 'b.title';
                            elseif($i == 'author') $match = 'ma.author_name';
                            elseif($i == 'subject') $match = 'mt.topic';
                            elseif($i == 'isbn') $match = 'b.isbn_issn';
                            elseif($i == 'gmd') $match = 'mg.gmd_name';

                            if($i != 'isbn'){
                                $_sql_content .= " AND MATCH(".$match.") AGAINST('+".$v."' IN BOOLEAN MODE)";
                            }
                            else{
                                $_sql_content .= " AND ".$match." = '".$v ."'";
                            }
                        }
                    }
                // }
            }elseif($_GET['p'] == 'ebook'){
                $_sql_content .= " AND MATCH(`title`) AGAINST('$search_query' IN BOOLEAN MODE)";  
            }/*elseif($_GET['p'] == 'repobuku' OR $_GET['p'] == 'repomajalah' OR $_GET['p'] == 'repoprosiding' OR $_GET['p'] == 'repobsnweekly' OR $_GET['p'] == 'repolaporankinerja' OR $_GET['p'] == 'repolaporanpenelitian' OR $_GET['p'] == 'reposkripsi' OR $_GET['p'] == 'repopublikasilain'){
                $_sql_content .= " AND title LIKE '%$search_query%'";  
            }*/else{
                $_sql_content .= " AND MATCH(`content_title`, `content_desc`) AGAINST('$search_query' IN BOOLEAN MODE)";    
            }
            
        }


        if($_GET['p'] == 'news'){
            $_sql_content .= " ORDER BY `berita_update_date` DESC";    
        }elseif($_GET['p'] == 'article'){
            $_sql_content .= " ORDER BY `artikel_update_date` DESC";    
        }elseif($_GET['p'] == 'agenda'){
            $_sql_content .= " ORDER BY `agenda_update_date` DESC";    
        }elseif($_GET['p'] == 'kotaksaran'){
			$_sql_content .= " ORDER BY `ks_create_date` DESC";   
		}elseif($_GET['p'] == 'usulbuku'){
			$_sql_content .= " ORDER BY `ub_create_date` DESC";   
		}elseif($_GET['p'] == 'book' OR $_GET['p'] == 'ebook' OR $_GET['p'] == 'repobuku' OR $_GET['p'] == 'repomajalah' OR $_GET['p'] == 'repoprosiding' OR $_GET['p'] == 'repobsnweekly' OR $_GET['p'] == 'repolaporankinerja' OR $_GET['p'] == 'repolaporanpenelitian' OR $_GET['p'] == 'reposkripsi' OR $_GET['p'] == 'repopublikasilain'){
            $_sql_content .= " GROUP BY b.biblio_id, b.title, mp.publisher_name, b.publish_year, b.image, b.isbn_issn";
			$_sql_content .= " ORDER BY b.`last_update` DESC";
		}
        
        $_sql_content .= " LIMIT $max_each_page OFFSET $offset";
        
        $_content_q = $obj_db->query($_sql_content);
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        if (is_object($_content_q)) {
            while ($_content_d = $_content_q->fetch_assoc()) {
                $contents[] = $_content_d;
            }
        }

        return $contents;
    }

    public function getSingleContent($obj_db){
        global $sysconf;
        $contents = array();

        // query content
        if($_GET['p'] == 'news'){
            $_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_berita LEFT JOIN user ON setneg_berita.berita_create_by = user.user_id WHERE ispublish = 1 AND berita_id = ".(int)$_GET['id'];
        }elseif($_GET['p'] == 'article'){
            $_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_artikel LEFT JOIN user ON setneg_artikel.artikel_create_by = user.user_id WHERE ispublish = 1 AND artikel_id = ".(int)$_GET['id'];
        }elseif($_GET['p'] == 'agenda'){
            $_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM setneg_agenda LEFT JOIN user ON setneg_agenda.agenda_create_by = user.user_id WHERE ispublish = 1 AND agenda_id = ".(int)$_GET['id'];
        }else{
            $_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM content WHERE is_news=1";
        }
        
        $_content_q = $obj_db->query($_sql_content);
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return count($contents) > 0? $contents[0] : $contents;
    }
    
    public function get($obj_db, $str_path = '')
    {
        global $sysconf;
        $_path = strtolower(trim($str_path));
        if (!$_path) {
            return;
        }

        if (preg_match('@^admin.+@i', $_path)) {
            $_unauthorized = !isset($_SESSION['uid']) AND !isset($_SESSION['uname']) AND !isset($_SESSION['realname']);
            if ($_unauthorized) {
                return;
            }
        }

        // language
        $_lang = strtolower($sysconf['default_lang']);
        $_path_lang = $_path.'_'.$_lang;

        // check for language
        $_sql_check = sprintf('SELECT COUNT(*) FROM content WHERE content_path=\'%s\'', $obj_db->escape_string($_path_lang));
        $_check_q = $obj_db->query($_sql_check);
        $_check_d = $_check_q->fetch_row();
        if ($_check_d[0] > 0) {
          $_path = $_path_lang;
        }

        // query content
        $_sql_content = sprintf('SELECT * FROM content WHERE content_path=\'%s\'', $obj_db->escape_string($_path));
        $_content_q = $obj_db->query($_sql_content);
        // get content data
        $_content_d = $_content_q->fetch_assoc();
        if (!$_content_d['content_title'] OR !$_content_d['content_path']) {
            return false;
        } else {
            $_content['Title'] = $_content_d['content_title'];
            $_content['Path'] = $_content_d['content_path'];
            $_content['Content'] = $_content_d['content_desc'];
            // strip html
            if ($this->strip_html) {
                $_content['Content'] = strip_tags($_content['Content'], $this->allowed_tags);
            }

            return $_content;
        }
    }
	public function getBuku($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=2";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
	 
	 public function getMajalah($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=3";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
	 
	 public function getProsiding($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=4";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
	 
	 public function getWeekly($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=5";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
	 
	 public function getKinerja($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=6";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
	 
	 public function getPenelitian($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=7";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
	 
	 public function getSkripsi($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=8";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
	 
	 public function getPublikasi($obj_db, $max_each_page = 10, &$total, $search_query = ''){
		global $sysconf;
        $contents = array();
        $page = 1;
        $offset = 0;
        if (isset($_GET['page'])) {
            $page = (integer)$_GET['page'];
        }
        if ($page > 1) {
            $offset = ($page*$max_each_page)-$max_each_page;
        }
        
        // language
        $_lang = strtolower($sysconf['default_lang']);

        // query content
		$_sql_content = "SELECT SQL_CALC_FOUND_ROWS * FROM biblio LEFT JOIN mst_publisher ON mst_publisher.publisher_id = biblio.publisher_id WHERE opac_hide = 0 AND collection_type=9";
        
            
        $_content_q = $obj_db->query($_sql_content);
        // echo $_sql_content;
        
        // get total rows
        $_total_rows = $obj_db->query('SELECT FOUND_ROWS()');
        $_total_rows_d = $_total_rows->fetch_row();
        $total = $_total_rows_d[0];
        
        // get content data
        while ($_content_d = $_content_q->fetch_assoc()) {
            $contents[] = $_content_d;
        }

        return $contents;
	 }
}
