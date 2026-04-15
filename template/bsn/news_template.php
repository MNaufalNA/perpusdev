<?php 

/*
=========================
Scraping the image
=========================
*/
function get_img_ur($news_id)
{
	global $sysconf;
	$html   = @file_get_contents($sysconf['baseurl']."/index.php?p=news&id=".$news_id);
	if ($html == FALSE) {
		return "http://localhost/perpus-bsn/template/bsn/images/no-thumb.jpg";
	}
	$doc  = new DOMDocument();
	libxml_use_internal_errors(TRUE);
	$doc->loadHTML($html);
	$finder = new DOMXPath($doc);
	$node   = $finder->query('//div/p/img/@src');

	if ($node->length > 0) {
	return $node->item(0)->nodeValue;
	}
}

function news_list_tpl($title, $path, $cover, $author, $date, $summary, $content, $objUtility) {?>
		<div class="blog_box1">
		<div class="col-md-3">
			<div class="news-image">				
				<a href="<?php echo 'index.php?p=news&id='.$path ?>"><img class="img-thumbnail" src="<?php echo empty($cover) ? './images/no-cover.png': './images/news/'.$cover; ?>"></a>
			</div>
		</div>
		<div class="col-md-9">
			<dl class="item_info_dl">
				<h3><a href="<?php echo 'index.php?p=news&id='.$path ?>"><?php echo $title ?></a></h3>
				<dd>
					<address class="item_createdby">Oleh <?php echo $author; ?></address>
				</dd>
				<dd>
					<time datetime="<?php echo $date ?>" class="item_published"><i class="fa fa-clock-o"></i> <?php echo $objUtility->formatTanggalIndonesia($date); ?></time>
				</dd>
			</dl>
			<p><?php echo $summary ?>...<br><a href="<?php echo 'index.php?p=news&id='.$path ?>"> Baca Selengkapnya...</a></p><br>
			</div>
		</div>
<?php } ?>