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
	$vids = $dbs->query("select * from setneg_video where ispublish=1 order by video_id");
	if ($vids->num_rows > 0){
		while ($v = $vids->fetch_assoc()) {?>
	  <div class="col-md-3">
		<figure class="team_member" style="height:200px; margin-bottom:30px;">
			<img src="<?php echo './files/video/cover/'.$v['video_cover']?>" class="img-responsive wp-post-image" height="100%" width="100%" alt="<?php echo $v['video_cover']; ?>"/>
			<div></div>
			<figcaption><h3 class="person-title"><?php echo $v['video_judul']?></h3>
				<div class="person-social">
					<ul class="social-person">
						<li><a itemprop="name" property="name" class="openPopUp" title="<?php echo $v['video_judul']?>" href="./index.php?p=multimediastream&video=1&vid=<?php echo $v['video_id']?>" width="635" height="450"><i class="fa fa-play"></i></a></li>
					</ul>
			  </div>
		   </figcaption>
		 </figure>
	  </div>
<?php	
		}
	}else{
		
	}
?>
   </div>
</div>   