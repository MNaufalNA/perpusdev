<?php function article_list_tpl($title, $path, $author, $date, $summary, $content, $objUtil) { ?>
		<div class="blog_box1">
			<dl class="item_info_dl">
				<h2><a href="<?php echo 'index.php?p=article&id='.$path ?>"><?php echo $title ?></a></h2>
				<dd>
					<address class="item_createdby">Oleh <?php echo $author; ?></address>
				</dd>
				<dd>
					<time datetime="<?php echo $date ?>" class="item_published"><i class="fa fa-clock-o"></i> <?php echo $objUtil->formatTanggalIndonesia($date) ?></time>
				</dd>
				<dd>
					<span class="item_published"><i class="fa fa-language"></i> <?php echo 'Indonesia' ?></span>
				</dd>
			</dl>
			<p><?php echo $summary ?>...<br><a href="<?php echo 'index.php?p=article&id='.$path ?>"> Baca Selengkapnya...</a></p>
		</div>
<?php } ?>