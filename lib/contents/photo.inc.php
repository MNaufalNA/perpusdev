<?php

/**
 * Copyright (C) 2016  c0jack (c0jack@outlook.com)
 *
 * This file is related to SLiMS (Senayan Library Management System.
 * It is an integrated part of SLiMS distribution. Do not delete
 * this file.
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

$version = "c42bab9fd2925ceb03f7dd9cfb3b6342027c877b";

?>
<div class="features">
   <div class="container">
<?php
	$photos = $dbs->query("select * from setneg_photo where ispublish=1 order by id");
	if ($photos->num_rows > 0) :
		while ($photo = $photos->fetch_assoc()) : ?>
	  <div class="col-md-3">
		<figure class="team_member" style="height:200px; margin-bottom:30px;">
			<img src="<?php echo './files/photo/'.$photo['file']?>" class="img-responsive wp-post-image" height="100%" width="100%" alt="<?php echo $photo['title']; ?>"/>
			<div></div>
			<figcaption><a itemprop="name" property="name" class="openPopUp" title="<?php echo $photo['title']?>" href="index.php?p=fstream&photo=1&fname=<?php echo $photo['file']?>" width="635" height="450"><h3 class="person-title"><?php echo $photo['title']?></h3></a>
		   </figcaption>
		 </figure>
	  </div>
<?php endwhile; endif;?>
   </div>
</div>