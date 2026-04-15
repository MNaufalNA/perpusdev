<?php
/**
 * Comment class
 * Class for record comment
 *
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
 * Some security patches by Hendro Wicaksono (hendrowicaksono@yahoo.com)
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

function showComment($_detail_id)
    {
		global $dbs, $sysconf;
        require SIMBIO.'simbio_GUI/paging/simbio_paging.inc.php';
		$_list_comment = '';
		$_recs_each_page = 5;
		$_pages_each_set = 10;
		$_all_recs = 0;
		
		if (ISSET($_GET['page']) && $_GET['page']>1) {
			$page = $_GET['page'];
		} else {
			$page  = 1;
		}
		$_sql = "Select c.comment, m.member_name, c.input_date from comment AS c
		 LEFT JOIN biblio AS b ON b.biblio_id = c.biblio_id
		 LEFT JOIN member AS m ON m.member_id = c.member_id
		 WHERE b.biblio_id =".$_detail_id.
		 " ORDER BY c.last_update DESC";
		$commlist = $dbs->query($_sql);
		if ($commlist) {
			$_all_recs = $commlist->num_rows;
		}
		if ($_all_recs >0) {
			$_page = ($page -1) * $_recs_each_page;
			$_sql .= " Limit " . $_page. ", " . $_recs_each_page;
			$commlist = $dbs->query($_sql);
			$_list_comment .= $sysconf['template']['theme'] == 'setneg'? '<div class="comment-found"><h4>'. $_all_recs .' '. __(' comments available'). '</h4></div>' : '<div class="comment-found">'. $_all_recs . __(' comments available'). '</div>'; 
			$_list_comment .= $sysconf['template']['theme'] == 'setneg'? '<ul class="comment-list">' : '';
			while ($_data = $commlist->fetch_assoc()) {
				if($sysconf['template']['theme'] == 'setneg'){
					$_list_comment .= '<li>';
				    $_list_comment .= '<div class="author-box">';
				    $_list_comment .= '<div class="author-box_left"><img src="template/setneg/images/author.png" class="img-responsive" alt=""/></div>';
				    $_list_comment .= '<div class="author-box_right">';
				    $_list_comment .= '<h5>'.$_data['member_name'].'</h5>';
			        $_list_comment .= '<span class="m_1">'.$_data['input_date'].'</span>';
			        $_list_comment .= '<p>'.$_data['comment'].'</p>';
				    $_list_comment .= '</div>';
				    $_list_comment .= '<div class="clearfix"> </div>';
				    $_list_comment .= '</div>';
				  	$_list_comment .= '</li>';
				}else{
					$_list_comment .= '<div class="comments">';
					$_list_comment .= '<div class="comment-member">'.$_data['member_name']. __(' at ') . $_data['input_date']. __(' write'). '</div>';
					$_list_comment .= '<div class="comment-content">'. $_data['comment'] . '</div>';
					$_list_comment .= '</div>';			
				}
			}
			$_list_comment .= $sysconf['template']['theme'] == 'setneg'? '</ul>' : '';
			$_list_comment .= '<div class="comment-found">'.simbio_paging::paging($_all_recs, $_recs_each_page, $int_pages_each_set = 10, '', '_self').'</div>';
		}

		if (ISSET($_SESSION['mid'])) {
		// Comment form
			$_forms  = '<form method="post" action="index.php?p=show_detail&id='.$_detail_id.'" class="comment-form">';
			$_forms .= $sysconf['template']['theme'] == 'setneg'? simbio_form_element::textField('textarea','comment','','placeholder="Add your comment" class="form-control"'). '<br />' : simbio_form_element::textField('textarea','comment','','placeholder="Add your comment" class="comment-input"'). '<br />';;
			$_forms .= $sysconf['template']['theme'] == 'setneg'? '<input type="submit" name="SaveComment" value="Save comment" class="submit_1 btn btn-primary btn-block">' : '<input type="submit" name="SaveComment" value="Save comment" class="button">';
			$_forms .= '</form>';
			return $_list_comment.$_forms;
		} else  {
			return $_list_comment;
		}

    }
