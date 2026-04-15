<?php
/**
 * biblio_list model
 * Template/Abstract Class for bibliographic records listing
 *
 * Copyright (C) 2010 Arie Nugraha (dicarve@yahoo.com)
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

abstract class biblio_list_model
{
  /* Public properties */
  public $num_rows = 0;
  public $num2show = 10;
  public $xml_detail = true;
  public $xml_result = true;
  public $only_promoted = false;
  public $show_labels = true;
  public $stop_words = array('a', 'an', 'of', 'the', 'to', 'so', 'as', 'be');
  public $query_time = 0;
  public $disable_item_data = false;
  public $enable_mark = true;
  public $query_error;
  public $current_page = 1;
  public $item_availability_message = 'none copy available';
  public $words = array();
  /* Protected properties */
  protected $obj_db = false;
  protected $resultset = false;
  protected $subquery = array();
  protected $biblio_ids = array();
  protected $emulate_short_word_search = false;
  protected $queries_word_num_allowed = 20;
  protected $criteria = array();
  protected $label_cache = array();
  protected $custom_fields = array();
  protected $enable_custom_frontpage = false;
  protected $orig_query;
  protected $searchable_fields = array('title', 'author', 'subject', 'isbn',
	   'gmd', 'colltype', 'class', 'callnumber', 'notes',
	   'publisher', 'publish_year', 'itemcode', 'location');
  protected $field_join_type = array();

  /**
   * Class Constructor
   *
   * @param   object  $obj_db
   * @param   integer	$int_num_show
   */
  public function __construct($obj_db, $int_num_show = 20) {
	  $this->obj_db = $obj_db;
	  $this->num2show = $int_num_show;
  }


  /**
   * Method to set search criteria
   * Extend this method
   *
   * @param   string  $str_criteria
   * @return  void
   */
  public function setSQLcriteria($str_criteria) { }


  /**
   * Method to compile SQL statement based on criteria
   *
   * @param   string  $str_criteria
   * @return  void
   */
  protected function compileSQL() { }


  /**
   * Method to get string of authors data of bibliographic record
   *
   * @param   object	$obj_db
   * @param   integer	$int_biblio_id
   * @param   boolean	$bool_return_array
   * @return  mixed
   */
  public static function getAuthors($obj_db, $int_biblio_id, $bool_return_array = false) {
	$_authors = '';
	$_authors_arr = array();
	$_sql_str = 'SELECT a.author_name, a.author_id FROM biblio_author AS ba
      LEFT JOIN biblio AS b ON ba.biblio_id=b.biblio_id
      LEFT JOIN mst_author AS a ON ba.author_id=a.author_id WHERE ba.biblio_id='.$int_biblio_id;
    // query the author
    $_author_q = $obj_db->query($_sql_str);
    // concat author data
    while ($_author_d = $_author_q->fetch_row()) {
      $counter = count ($_author_d);
      $_authors .= $_author_d[0];
	  if ($bool_return_array) {
		$_authors_arr[] = $_author_d[0];
	  }
      $_authors .= ' - ';
    }
	if ($bool_return_array) {
	  return $_authors_arr;
	} else {
	  return $_authors;
	}
  }


  /**
   * Method to get list of document IDs of result
   *
   * @return  mixed
   */
  public function getDocumentIds() {
    $_temp_resultset = $this->resultset;
    while ($_biblio_d = $_temp_resultset->fetch_assoc()) { $this->biblio_ids[] = $_biblio_d['biblio_id']; }
    unset($_temp_resultset);
    return $this->biblio_ids;
  }


  /**
   * Method to print out document records
   *
   * @param   object  $obj_db
   * @param   integer $int_num2show
   * @param   boolean $bool_return_output
   * @return  string
   */
  public function getDocumentList($bool_return_output = true) {
    global $sysconf;
    $_sql_str = $this->compileSQL();
    // start time
    $_start = function_exists('microtime')?microtime(true):time();
    // execute query
    $this->resultset = $this->obj_db->query($_sql_str);
    if ($this->obj_db->error) {
      $this->query_error = $this->obj_db->error;
    }
    // get total number of rows from query
    $_total_q = $this->obj_db->query('SELECT FOUND_ROWS()');
    $_total_d = $_total_q->fetch_row();
    $this->num_rows = $_total_d[0];
    // end time
    $_end = function_exists('microtime')?microtime(true):time();
    $this->query_time = round($_end-$_start, 5);
    if ($bool_return_output) {
      // return the html result
      return $this->makeOutput();
    }
  }

  /**
   * Method to make an output of document records
   *
   * @return  string
   */
  protected function makeOutput() {
    global $sysconf;
    // init the result buffer
    $_buffer = '';
    // keywords from last search
    $_keywords = '';
    // loop data
    $_i = 0;
    if (!$this->resultset) {
      return '<div class="errorBox">Query error : '.$this->query_error.'</div>';
    }

    if (isset($_GET['keywords'])) {
      $_keywords = urlencode(trim(urldecode($_GET['keywords'])));
    }
    // include biblio list HTML template callback
    include SB.$sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/biblio_list_template.php';
    $settings = '';
    $settings = get_object_vars($this);
    $settings['keywords'] = $_keywords;
	  $settings['search_method'] = 'single'; // if search in this library
    while ($_biblio_d = $this->resultset->fetch_assoc()) {
      $_buffer .= biblio_list_format($this->obj_db, $_biblio_d, $_i, $settings, $return_back);
      $_i++;
    }

    // free resultset memory
    $this->resultset->free_result();

    // paging
    if (($this->num_rows > $this->num2show)) {
      $_paging = '<div class="biblioPaging">'.simbio_paging::paging($this->num_rows, $this->num2show, 5).'</div>';
    } else {
      $_paging = '';
    }

    $_biblio_list = '';
    $_is_member_logged_in = utility::isMemberLogin() && $this->enable_mark;
    if ($_paging) {
    	$_biblio_list .= $_paging;
    }
    if ($_is_member_logged_in) {
      $_submit = '<div class="biblioMarkFormAction"><input type="submit" name="markBiblio" value="'.__('Put marked selection into basket').'" /></div>';
      $_biblio_list .= '<form class="biblioMarkForm" method="post" action="index.php?p=member#biblioBasket">';
      $_biblio_list .= $_submit;
    }
    $_biblio_list .= $_buffer;
    if ($_is_member_logged_in) {
      $_biblio_list .= $_submit;
      $_biblio_list .= '</form>';
    }
    if ($_paging) {
      $_biblio_list .= $_paging;
    }
    return $_biblio_list;
  }



  /**
   * Method to make an output of document records in simple XML format
   *
   * @return  string
   */
  public function XMLresult() {
    global $sysconf;
    $mods_version = '3.3';
    // loop data
    $_buffer = '<modsCollection xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns="http://www.loc.gov/mods/v3" xmlns:slims="http://slims.web.id" xsi:schemaLocation="http://www.loc.gov/mods/v3 http://www.loc.gov/standards/mods/v3/mods-3-3.xsd">'."\n";
    $xml = new XMLWriter();
    $xml->openMemory();
    $xml->setIndent(true);
    
    $xml->startElementNS('slims', 'resultInfo', null);
    $xml->startElementNS('slims', 'modsResultNum', null); $xml->writeCdata($this->num_rows); $xml->endElement();
    $xml->startElementNS('slims', 'modsResultPage', null); $xml->writeCdata($this->current_page); $xml->endElement();
    $xml->startElementNS('slims', 'modsResultShowed', null); $xml->writeCdata($this->num2show); $xml->endElement();
    $xml->endElement();
	
    while ($_biblio_d = $this->resultset->fetch_assoc()) {
      $xml->startElement('mods');
      $xml->writeAttribute('version', $mods_version);
      $xml->writeAttribute('ID', $_biblio_d['biblio_id']);
      
      // parse title
      $_title_sub = '';
      if (stripos($_biblio_d['title'], ':') !== false) {
        $_title_main = trim(substr_replace($_biblio_d['title'], '', stripos($_biblio_d['title'], ':')+1));
        $_title_sub = trim(substr_replace($_biblio_d['title'], '', 0, stripos($_biblio_d['title'], ':')+1));
      } else {
        $_title_main = trim($_biblio_d['title']);
      }

      // parse title
      $_title_main = trim($_biblio_d['title']);
      $_title_sub = '';
      $_title_statement_resp = '';
      if (stripos($_biblio_d['title'], '/') !== false) {
          $_title_main = trim(substr_replace($_biblio_d['title'], '', stripos($_biblio_d['title'], '/')+1));
	  $_title_statement_resp = trim(substr_replace($_biblio_d['title'], '', 0, stripos($_biblio_d['title'], '/')+1));
      }
      if (stripos($_biblio_d['title'], ':') !== false) {
          $_title_main = trim(substr_replace($_biblio_d['title'], '', stripos($_biblio_d['title'], ':')+1));
          $_title_sub = trim(substr_replace($_biblio_d['title'], '', 0, stripos($_biblio_d['title'], ':')+1));
      }

      $xml->startElement('titleInfo');
      $xml->startElement('title');
      $xml->writeCData($_title_main);
      $xml->endElement();
      if ($_title_sub) {
          // $_xml_output .= '<subTitle><![CDATA['.$_title_sub.']]></subTitle>'."\n";
          $xml->startElement('subTitle');
          $xml->writeCData($_title_sub);
          $xml->endElement();
      }
      // $_xml_output .= '</titleInfo>'."\n";
      $xml->endElement();

      // get the authors data
      $_biblio_authors_q = $this->obj_db->query('SELECT a.*,ba.level FROM mst_author AS a'
        .' LEFT JOIN biblio_author AS ba ON a.author_id=ba.author_id WHERE ba.biblio_id='.$_biblio_d['biblio_id']);
      while ($_auth_d = $_biblio_authors_q->fetch_assoc()) {
        // some rules to set name type in mods standard
        if ($sysconf['authority_type'][$_auth_d['authority_type']] == 'Personal Name') {
          $sysconf['authority_type'][$_auth_d['authority_type']] = 'personal';
        } elseif ($sysconf['authority_type'][$_auth_d['authority_type']] == 'Organizational Body') {
          $sysconf['authority_type'][$_auth_d['authority_type']] = 'corporate';
        } elseif ($sysconf['authority_type'][$_auth_d['authority_type']] == 'Conference') {
          $sysconf['authority_type'][$_auth_d['authority_type']] = 'conference';
        } else {
          $sysconf['authority_type'][$_auth_d['authority_type']] = 'personal';
        }
        $xml->startElement('name'); $xml->writeAttribute('type', $sysconf['authority_type'][$_auth_d['authority_type']]); $xml->writeAttribute('authority', $_auth_d['auth_list']);
        $xml->startElement('namePart'); $xml->writeCData($_auth_d['author_name']); $xml->endElement();
        $xml->startElement('role');
            $xml->startElement('roleTerm'); $xml->writeAttribute('type', 'text');
            $xml->writeCData($sysconf['authority_level'][$_auth_d['level']]);
            $xml->endElement();
        $xml->endElement();
        $xml->endElement();
      }
      
      $_biblio_authors_q->free_result();
      $xml->startElement('typeOfResource'); $xml->writeAttribute('collection', 'yes'); $xml->writeCData('mixed material'); $xml->endElement();
      $xml->startElement('identifier'); $xml->writeAttribute('type', 'isbn'); $xml->writeCData(str_replace(array('-', ' '), '', $_biblio_d['isbn_issn'])); $xml->endElement();

      // imprint/publication data
      $xml->startElement('originInfo');
      $xml->startElement('place');
          $xml->startElement('placeTerm'); $xml->writeAttribute('type', 'text'); $xml->writeCData($_biblio_d['publish_place']); $xml->endElement();
          $xml->startElement('publisher'); $xml->writeCData($_biblio_d['publisher']); $xml->endElement();
          $xml->startElement('dateIssued'); $xml->writeCData($_biblio_d['publish_year']); $xml->endElement();
      $xml->endElement();
      $xml->endElement();

      // images
      $_image = '';
      if (!empty($_biblio_d['image'])) {
        $_image = urlencode($_biblio_d['image']);
	$xml->startElementNS('slims', 'image', null); $xml->writeCdata($_image); $xml->endElement();
      }

      $xml->endElement(); // MODS
    }
    // free resultset memory
    $this->resultset->free_result();
    
    $_buffer .= $xml->outputMemory();
    $_buffer .= '</modsCollection>';

    return $_buffer;
  }


  /**
   * Method to make an output of document records in JSON-LD format
   *
   * @return  string
   */
  public function JSONLDresult() {
    global $sysconf;
    $jsonld['@context'] = 'http://schema.org';
    $jsonld['@type'] = 'Book';

    // loop data
    $jsonld['total_rows'] = $this->num_rows;
    $jsonld['page'] = $this->current_page;
    $jsonld['records_each_page'] = $this->num2show;
    $jsonld['@graph'] = array();
	while ($_biblio_d = $this->resultset->fetch_assoc()) {
      $record = array();
      $record['@id'] = 'http://'.$_SERVER['SERVER_NAME'].SWB.'index.php?p=show_detail&id='.$_biblio_d['biblio_id'];
      $record['name'] = trim($_biblio_d['title']);

      // get the authors data
      $_biblio_authors_q = $this->obj_db->query('SELECT a.*,ba.level FROM mst_author AS a'
        .' LEFT JOIN biblio_author AS ba ON a.author_id=ba.author_id WHERE ba.biblio_id='.$_biblio_d['biblio_id']);
	  $record['author'] = array();
      while ($_auth_d = $_biblio_authors_q->fetch_assoc()) {
		$record['author']['name'][] = trim($_auth_d['author_name']);
      }
      $_biblio_authors_q->free_result();

	  // ISBN
	  $record['isbn'] = $_biblio_d['isbn_issn'];

	  // publisher
	  $record['publisher'] = $_biblio_d['publisher'];

	  // publish date
	  $record['dateCreated'] = $_biblio_d['publish_year'];

			// doc images
      $_image = '';
      if (!empty($_biblio_d['image'])) {
        $_image = urlencode($_biblio_d['image']);
		$record['image'] = $_image;
      }

	  $jsonld['@graph'][] = $record;
    }

    // free resultset memory
    $this->resultset->free_result();

    return str_ireplace('\/', '/', json_encode($jsonld));
  }



  /**
   * Method to make an output of document records in simple XML format
   *
   * @return  string
   */
  public function RSSresult() {
    global $sysconf;
    // loop data
    $_buffer = '<rss version="2.0">'."\n";
    $_buffer .= '<channel>'."\n";
    $_buffer .= '<title><![CDATA[Collection of '.$sysconf['library_name'].']]></title>'."\n";
    $_buffer .= '<link><![CDATA[http://'.$_SERVER['SERVER_NAME'].SWB.']]></link>'."\n";
    $_buffer .= '<description><![CDATA[New collection of '.$sysconf['library_name'].']]></description>'."\n";
    $_buffer .= "\n";

    while ($_biblio_d = $this->resultset->fetch_assoc()) {
      $_buffer .= '<item>'."\n";
      $_buffer .= ' <title><![CDATA['.trim($_biblio_d['title']).']]></title>'."\n";
      $_buffer .= ' <link><![CDATA[http://'.$_SERVER['SERVER_NAME'].SWB.'/index.php?p=show_detail&id='.$_biblio_d['biblio_id'].']]></link>'."\n";
      $_buffer .= ' <pubDate><![CDATA['.date('D, d F Y H:i:s', strtotime($_biblio_d['input_date'])).']]></pubDate>'."\n";

      // get the authors data
      $_authors = $this->getAuthors($this->obj_db, $_biblio_d['biblio_id']);
			// remove last comma
      $_buffer .= ' <author><![CDATA['.$_authors.']]></author>'."\n";

      $_buffer .= '<description><![CDATA[Author: '.$_authors.' ISBN: '.$_biblio_d['isbn_issn'].']]></description>'."\n";
      $_buffer .= '</item>'."\n";
    }
    $_buffer .= '</channel>';
    $_buffer .= '</rss>';

    // free resultset memory
    $this->resultset->free_result();

    return $_buffer;
  }

  public function search_collection(){
    global $sysconf;
    if (!isset($_GET['page']) OR $_GET['page'] < 1){
      $_page = 1;
    } else{
      $_page = (integer)$_GET['page'];
    }

    // count the row offset
    if ($_page <= 1) {
      $_offset = 0;
    } else {
      $_offset = ($_page*$this->num2show) - $this->num2show;
    }

    $title = '';
    if (isset($_GET['title'])) {
      $title = trim(strip_tags(urldecode($_GET['title'])));
    }
    $author = '';
    if (isset($_GET['author'])) {
      $author = trim(strip_tags(urldecode($_GET['author'])));
    }
    $subject = '';
    if (isset($_GET['subject'])) {
      $subject = trim(strip_tags(urldecode($_GET['subject'])));
    }
    $isbn = '';
    if (isset($_GET['isbn'])) {
      $isbn = trim(strip_tags(urldecode($_GET['isbn'])));
    }

    $param = '';
    if ($title || $author || $subject || $isbn) {
      $where = array();
      $where_berita = array();
      $where_agenda = array();

      if ($title) {
        $where['b.title'] = $title;
        $where_berita[] = $title;
        $where_agenda[] = $title;
        $param .= 'title='.$title;
      }
      if ($author) {
        $where['ma.author_name'] = $author;
        $where_berita[] = $author;
        $where_agenda[] = $author;
        if($param != '') $param .= '&';
        $param .= 'author='.$author;
      }
      if ($subject) {
        $where['mt.topic'] = $subject;
        $where_berita[] = $subject;
        $where_agenda[] = $subject;
        if($param != '') $subject .= '&';
        $param .= 'subject='.$subject;
      }
      if ($isbn) {
        $where['b.isbn_issn'] = $isbn;
        $where_berita[] = $isbn;
        $where_agenda[] = $isbn;
        if($param != '') $subject .= '&';
        $param .= 'isbn='.$isbn;
      }
    }else{
      //header('location:index.php');
      utility::jsAlert(__('Anda tidak memasukkan kata kunci pencarian.'));
      echo '<script type="text/javascript">window.history.back()</script>';
      exit();
    }

    $arr_collection_types = array(
      0 => array('Bibliografi', 'book'), 
      2 => array('Buku Terbitan BSN', 'repobuku'), 
      3 => array('Majalah SNI Valuasi', 'repomajalah'), 
      4 => array('Prosiding dan Materi Seminar Lainnya', 'repoprosiding'), 
      5 => array('BSN Weekly News', 'repobsnweekly'), 
      6 => array('Laporan Kinerja / Laporan Tahunan', 'repolaporankinerja'), 
      7 => array('Laporan Penelitian / Kajian', 'repolaporanpenelitian'), 
      8 => array('Skripsi / Tesis / Disertasi', 'reposkripsi'), 
      9 => array('Publikasi Lainnya', 'repopublikasilain'),
      10 => array('Berita', 'news'), // berita
      11 => array('Agenda', 'agenda')
    ); // 1 => 'Ebook', 
    $collections = array();
    foreach ($arr_collection_types as $index => $value) {
      $collections[$index]['name'] = $value[0];
      $collections[$index]['link'] = $value[1];

      if($collections[$index]['link'] == 'news'){
        $query  = "SELECT SQL_CALC_FOUND_ROWS b.berita_id as id, b.berita_judul as title, b.berita_sinopsis as sinopsis, u.realname as author, berita_update_date FROM setneg_berita b";
        $query .= " LEFT JOIN user u ON b.berita_create_by = u.user_id";
        $query .= " WHERE b.ispublish = 1";
        $match = 'b.berita_judul, b.berita_sinopsis, b.berita_detail';
        $against = '';
        foreach ($where as $i => $v) {
          // $query .= " AND";
          // $query .= " (b.berita_judul LIKE '%".$v."%' OR b.berita_sinopsis LIKE '%".$v."%' OR b.berita_detail LIKE '%".$v."%')";
          if($against != '') $against .= ' ';
          $against .= '+'.$v;
        }
        $query .= " AND MATCH(".$match.") AGAINST ('".$against."' IN BOOLEAN MODE)";
        $query .= " ORDER BY b.berita_update_date DESC";
        $query .= " LIMIT 5";
      }elseif($collections[$index]['link'] == 'agenda'){
        $query  = "SELECT SQL_CALC_FOUND_ROWS a.agenda_id as id, a.agenda_judul as title, a.agenda_tanggal_mulai, a.agenda_tanggal_selesai, a.agenda_jam_mulai, a.agenda_jam_selesai, a.agenda_lokasi FROM setneg_agenda a";
        $query .= " WHERE a.ispublish = 1";
        $match = 'a.agenda_judul, a.agenda_detail, a.agenda_lokasi';
        $against = '';
        foreach ($where as $i => $v) {
          // $query .= " AND";
          // $query .= " (a.agenda_judul LIKE '%".$v."%' OR a.agenda_detail LIKE '%".$v."%' OR a.agenda_lokasi LIKE '%".$v."%')";
          if($against != '') $against .= ' ';
          $against .= '+'.$v;
        }
        $query .= " AND MATCH(".$match.") AGAINST ('".$against."' IN BOOLEAN MODE)";
        $query .= " ORDER BY a.agenda_update_date DESC";
        $query .= " LIMIT 5";
      }else{
        $query  = "SELECT SQL_CALC_FOUND_ROWS b.biblio_id as id, b.title as title, mp.publisher_name, GROUP_CONCAT(DISTINCT ma.author_name SEPARATOR ', ') author_names, GROUP_CONCAT(DISTINCT mt.topic SEPARATOR ', ') topics FROM biblio b";
        $query .= " LEFT JOIN biblio_author ba ON b.biblio_id = ba.biblio_id";
        $query .= " LEFT JOIN mst_author ma ON ba.author_id = ma.author_id";
        $query .= " LEFT JOIN biblio_topic bt ON b.biblio_id = bt.biblio_id";
        $query .= " LEFT JOIN mst_topic mt ON bt.topic_id = mt.topic_id";
        $query .= " LEFT JOIN mst_publisher mp ON b.publisher_id = mp.publisher_id";
        $query .= " WHERE b.collection_type = ".$index;
        $query .= " AND b.opac_hide = 0";
        // $match = '';
        // $against = '';
        foreach ($where as $i => $v) {
          // $query .= " AND ".$i." LIKE '%".$v."%'";
          // if($match != '') $match .= ', ';
          // $match .= $i;

          // if($against != '') $against .= ' ';
          // $against .= '+'.$v;
          $query .= " AND MATCH(".$i.") AGAINST ('".$v."' IN BOOLEAN MODE)";
        }
        $query .= " GROUP BY b.biblio_id, b.title, mp.publisher_name";
        $query .= " ORDER BY b.last_update DESC";
        $query .= " LIMIT 5";
      }

      $collections[$index]['datas'] = $this->obj_db->query($query);
      $collections[$index]['param'] = urlencode($param);
      $tot = $this->obj_db->query('SELECT FOUND_ROWS()')->fetch_row();
      $collections[$index]['total'] = $tot[0];
    }

    return $this->generateOutput($collections);
  }

  public function search_collection_multi_node($bool_return_output = true) {
    global $sysconf;
    if (!isset($_GET['page']) OR $_GET['page'] < 1){
      $_page = 1;
    } else{
      $_page = (integer)$_GET['page'];
    }

    // count the row offset
    if ($_page <= 1) {
      $_offset = 0;
    } else {
      $_offset = ($_page*$this->num2show) - $this->num2show;
    }

	$title = '';
    if (isset($_GET['title'])) {
      $title = trim(strip_tags(urldecode($_GET['title'])));
    }
    $author = '';
    if (isset($_GET['author'])) {
      $author = trim(strip_tags(urldecode($_GET['author'])));
    }
    $subject = '';
    if (isset($_GET['subject'])) {
      $subject = trim(strip_tags(urldecode($_GET['subject'])));
    }
    $isbn = '';
    if (isset($_GET['isbn'])) {
      $isbn = trim(strip_tags(urldecode($_GET['isbn'])));
    }

    if ($title || $author || $subject || $isbn) {
      $keywords = '';
      if ($title) { $keywords .= 'title='.$title.'+'; }
      if ($author) { $keywords .= 'author='.$author.'+'; }
      if ($subject) { $keywords .= 'subject='.$subject.'+'; }
      if ($isbn) { $keywords .= 'isbn='.$isbn; }
    }else{
      //header('location:index.php');
      utility::jsAlert(__('Anda tidak memasukkan kata kunci pencarian.'));
      echo '<script type="text/javascript">window.history.back()</script>';
      exit();
    }

    $results = $arr_node = array();
    for($i = 1; $i <= count($sysconf['node']); $i++){
      $arr_node = modsXMLsenayan($sysconf['node'][$i]['url'].'/index.php?resultXML=true&search=Search&limit=1000&keywords='.urlencode(rtrim($keywords, '+')), 'uri');
      
      if(!empty($arr_node['records'])){
        // add library location record
        for($x = 0; $x < count($arr_node['records']); $x++){
          $arr_node['records'][$x]['library_location'] = $sysconf['node'][$i]['url'];
          $arr_node['records'][$x]['library_desc'] = $sysconf['node'][$i]['desc'];
        }
        $results = array_merge($results, $arr_node['records']);  
      }
      unset($arr_node);
    }
    
    // insert search result into temporary table
    // create temporary_table
   $_sql_temp_table = 'CREATE TEMPORARY TABLE IF NOT EXISTS search_result_temp (
                  id INT(11) NOT NULL,
                  title text NOT NULL,
                  authors text DEFAULT NULL,
                  publisher text DEFAULT NULL,
                  publish_year varchar(4) DEFAULT NULL,
                  isbn_issn varchar(20) DEFAULT NULL,
                  library_location varchar(100) NOT NULL,
                  library_desc varchar(255) NOT NULL)';
    $_temp_table = $this->obj_db->query($_sql_temp_table);
    	
    $_sql_insert_temp = '';
    $total = 0;
    foreach ($results as $key => $value) {
      $author_name = '';
      foreach ($value['authors'] as $author) {
        $author_name .= $author['name'].'; ';
      }
      // run query
      $this->obj_db->query('INSERT INTO search_result_temp (id, title, authors, publisher, publish_year, isbn_issn, library_location, library_desc) VALUES ('.$value['id'].', \''.$this->obj_db->escape_string($value['title']).'\', \''.$this->obj_db->escape_string(rtrim(trim($author_name), ',')).'\', \''.$this->obj_db->escape_string($value['publisher']).'\', \''.$this->obj_db->escape_string($value['publish_year']).'\', \''.$this->obj_db->escape_string($value['isbn_issn']).'\', \''.$this->obj_db->escape_string($value['library_location']).'\', \''.$this->obj_db->escape_string($value['library_desc']).'\')');
      $total++;
      
    }

    $collections = $this->obj_db->query('SELECT title,publisher,publish_year,isbn_issn, GROUP_CONCAT(authors, \';\') AS pengarang, GROUP_CONCAT(CONCAT(\'<a href="\', library_location ,\'/index.php?p=show_detail&id=\', id,\'">\',library_desc,\'</a>\')) AS location, GROUP_CONCAT(CONCAT(\'<a href="index.php?p=show_detail&id=\', id,\'">\',title,\'</a>\')) as link_title from search_result_temp group by title,publisher,publish_year,isbn_issn LIMIT '.$_offset.', '.$this->num2show);
    
    if ($bool_return_output) {
      $this->num_rows = $total;
      // return the html result
      return $this->generateOutput($collections);
    }
  }

  protected function generateOutput($collections){
    global $sysconf;
    $settings = $return_back = array();

    $settings['search_method'] = 'multi'; // if search in many library using xml
	  $settings['num2show'] = $this->num2show;
    // include biblio list HTML template callback
    include SB.$sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/biblio_list_template.php';
    // $_biblio_list = biblio_list_format($this->obj_db, $collections, $this->num_rows, $settings, $return_back);
    $_biblio_list = biblio_list_format_bsn($this->obj_db, $collections, $this->num_rows, $settings, $return_back);
    /*$_is_member_logged_in = utility::isMemberLogin() && $this->enable_mark;
    if ($_paging) {
      $_biblio_list .= $_paging;
    }
    if ($_is_member_logged_in) {
      $_submit = '<div class="biblioMarkFormAction"><input type="submit" name="markBiblio" value="'.__('Put marked selection into basket').'" /></div>';
      $_biblio_list .= '<form class="biblioMarkForm" method="post" action="index.php?p=member#biblioBasket">';
      $_biblio_list .= $_submit;
    }
    $_biblio_list .= $_buffer;
    if ($_is_member_logged_in) {
      $_biblio_list .= $_submit;
      $_biblio_list .= '</form>';
    }
    if ($_paging) {
      $_biblio_list .= $_paging;
    }*/
    return $_biblio_list;
  }
}