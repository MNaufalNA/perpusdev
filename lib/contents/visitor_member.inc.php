<?php
/**
*
* Visitor Counter
* Copyright (C) 2010 Arie Nugraha (dicarve@yahoo.com)
* Modified By Eddy Subratha (eddy.subratha@gmail.com)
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

$allowed_counter_ip = array('127.0.0.1');
$remote_addr = $_SERVER['REMOTE_ADDR'];
$confirmation = 0;

foreach ($allowed_counter_ip as $ip) {
// change wildcard
    $ip = preg_replace('@\*$@i', '.', $ip);
    if ($ip == $remote_addr || $_SERVER['HTTP_HOST'] == 'localhost' || preg_match("@$ip@i", $ip)) {
        $confirmation = 1;
    }
}

if (!$confirmation) {
    header ("location: index.php");
}

// start the output buffering for main content
ob_start();



?>
<div id="masking"></div>
    <div class="s-visitor container">
        <div class="row">
            <div class="span4 offset4">
					<center><div class="visitor">
                    <h4><?php echo __('Check-in'); ?></h4>
                    <hr/>
                    <div class="info"><?php echo __('Silakan pilih tombol ANGGOTA (internal BSN) atau BUKAN ANGGOTA di bawah ini'); ?></div>
					<hr/>
                    <img id="visitorCounterPhoto" src="./images/persons/person.png" class="photo img-circle" />
                    <hr/>
					
                                 <div class="control-group">
                            <div class="controls"><a href="index.php?p=visitor_in"><input type="submit" id="in" name="in" value="<?php echo __('Member'); ?>" class="btn-block btn btn-primary"/></a></div></div>
						  <div class="control-group">
                            <div class="controls"><a href="index.php?p=visitor_ins"><input type="submit" id="counter" name="ins" value="<?php echo __('Non Member'); ?>"class="btn-block btn btn-primary"/></a></div></div>
                        
                        <div class="marginTop" ></div>                   
                </div></center>
            </div>
        </div>
    </div>
</div>


<?php
// main content
$main_content = ob_get_clean();
// page title
$page_title = $sysconf['library_name'].' :: Visitor Counter';
require_once $sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/login_template.inc.php';
exit();
