<?php
/**
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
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

// key to authenticate
define('INDEX_AUTH', '1');

require '../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-membership');
//require SB.'admin/default/session.inc.php';

// privileges checking
//$can_read = utility::havePrivilege('membership', 'r');
//if (!$can_read) { die(); }

require SIMBIO.'simbio_UTILS/simbio_date.inc.php';
require MDLBS.'membership/member_base_lib.inc.php';
require LIB.'phpmailer/PHPMailerAutoload.php';

// get data
//$item = $dbs->escape_string(trim($_GET['itemCode']));

// create member Instance
$member = new member($dbs, '');

// get member
/*$member_q = $dbs->query("SELECT r.*, m.member_name, m.member_email FROM reserve AS r
						INNER JOIN member AS m ON r.member_id = m.member_id
						WHERE item_code = '$item'");
$member_emails = array();
while ($member_d = $member_q->fetch_assoc()) {
	if($member_d['member_email'] != ''){
		array_push($member_emails, array('member_email' => $member_d['member_email'],  'member_name' => $member_d['member_name']));	
	}
}

// send e-mail
$status = $member->sendReserveNotice($item, $member_emails);
// get message
echo $status['message'];*/

// get reserve books
$_reserved_books_q = $dbs->query("SELECT item_code FROM reserve WHERE email_date IS NULL GROUP BY item_code");
while($_reserved_books_d = $_reserved_books_q->fetch_assoc()){
	// cek ketersediaan buku
	$_availabillity_book_q = $dbs->query("SELECT due_date FROM loan AS l LEFT JOIN item AS i ON l.item_code=i.item_code WHERE l.item_code='".$_reserved_books_d['item_code']."' AND is_lent=1 AND is_return=0");
	if ($_availabillity_book_q->num_rows < 1) {
		// cati tanggal terakhir kirim email
		$_last_emailed_date_q = $dbs->query("SELECT DATEDIFF(NOW(), (SELECT email_date FROM reserve INNER JOIN member ON reserve.member_id = member.member_id WHERE email_date IS NOT NULL AND item_code='".$_reserved_books_d['item_code']."' ORDER BY email_date DESC LIMIT 1)) AS selisih_hari");
		if($_last_emailed_date_q->num_rows < 3){
			// cari member yang belum dikirimi email
			$_member_q = $dbs->query("SELECT reserve.*, member_name, member_email FROM reserve INNER JOIN member ON reserve.member_id = member.member_id WHERE email_date is NULL AND item_code = '".$_reserved_books_d['item_code']."' ORDER BY reserve_date LIMIT 1");
			$_member_d = $_member_q->fetch_assoc();
			if(!empty($_member_d['member_email'])){
				$status = $member->sendReserveNotice($_reserved_books_d['item_code'], $_member_d['member_name'], $_member_d['member_email']);
				if($status['message'] == 'SENT'){
					$dbs->query("UPDATE reserve SET email_date = NOW() WHERE member_id = '".$_member_d['member_id']."' AND item_code = '".$_reserved_books_d['item_code']."'");
				}
			}
		}
	}
}
echo 'done';