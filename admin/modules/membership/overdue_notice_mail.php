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
;
require dirname(dirname(dirname(dirname(__FILE__)))).'/sysconfig.inc.php';

require SIMBIO.'simbio_UTILS/simbio_date.inc.php';
require MDLBS.'membership/member_base_lib.inc.php';
require LIB.'phpmailer/PHPMailerAutoload.php';

// get due date next 2 days
$_member_q = $dbs->query("select DISTINCT member_id from loan where due_date = date(now() + interval 2 day) and is_return = 0");
while($_member_d = $_member_q->fetch_assoc()){
    $member = new member($dbs, $_member_d['member_id']);
    $member->sendOverdueNotice(); // send email
}