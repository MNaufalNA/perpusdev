<?php
/**
 * @Author: c0jack
 * @Date:   2016-03-22 18:45:37
 * @Last Modified by:   c0jack
 * @Last Modified time: 2015-11-22 19:23:00
 */

/*
=========================
Be sure that this file not accessed directly
=========================
*/
if (!defined('INDEX_AUTH')) {
  die("can not access this file directly");
} elseif (INDEX_AUTH != 1) {
  die("can not access this file directly");
} 

/* 
=========================
Define current public template directory
=========================
*/
define('CURRENT_TEMPLATE_DIR', $sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/');

/* 
=========================
Load config template
=========================
*/
include 'tinfo.inc.php';

/* 
=========================
Load custome function
=========================
*/
include 'function.php';

/* 
=========================
Load header
- open html tag
- head tag
- open body tag
=========================
*/

include 'part/header.php';

/* 
=========================
Load content
=========================
| You can change the layout of template part
| by change/move/remove structure of load content part
*/
//include 'part/content/library-name.php';
include 'part/nav.php';

// main content
//include 'part/home-banner.php';
include 'part/main-content.php';

/* 
=========================
Load footer
- close body tag
- close html tag
=========================
*/
// include LIB."contents/chat.php";
include 'part/footer.php';