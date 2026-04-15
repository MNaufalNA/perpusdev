<div class="courses_box1 row">
	<div class="col-md-10 col-md-offset-1">
		<div class="col-md-3"> <!-- start left sidebar -->
			<div class="courses_box1-left">
				<?php echo $image ?>
			</div>
			<div class="personBox">
				<?php //echo $info;?>
				<!--<a class="btn btn-primary">XML Detail</a>
				<a class="btn btn-primary">Cite This</a>-->
			</div>
			<div class="social-nav icons_2">
				<h3>Bagikan ke</h3>
				<?php echo $social_shares ?>
				<br><br>
			</div>
			<div class="social-widget">
				<a href="#" onclick="javascript:window.history.back();"><< Kembali ke halaman sebelumnya</a>
			</div>
		</div> <!-- end left sidebar -->
		
		<div class="col-md-9 detail"> <!-- start main content -->
			<h3><?php echo $title ?></h3>
			<?php if(isset($_GET['show_content']) && $_GET['show_content']){
				// show content here
			}else{ ?>
			<p><?php echo $notes? $notes : "<em>".__('Description Not Available')."</em>"; ?></p>
			<div class="clearfix">&nbsp;</div>
			<div class="author-box">
				<div class="author-box-left"><i class="fa fa-edit"></i></div>
				<div class="author-box-right">		
					<h4><?php echo __('Author'); ?></h4>
					<p><?php echo  $authors ?></p>
				</div>
			</div>
			<?php if ($file_att)
			{?>
					<h4><i class="fa fa-arrow-circle-o-down"></i> <?php echo __('File Attachment'); ?></h4>
					<?php echo ($private_content == 1 && !utility::isMemberLogin()) ? 'Anda harus login untuk melihat koleksi ini.' : $file_att; ?>
				<?php
			}; ?>
			<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
				<div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingOne">
						<h4 class="panel-title">
							<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
								<i class="fa fa-bars icon_3"></i><?php echo __('Detail Information'); ?>
							</a>
						</h4>
					</div>
					<div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne" aria-expanded="true">
						<div class="panel-body">
							<table class="table table-responsive table-striped">
								<tbody>
									<tr>
										<td><?php echo __('Call Number'); ?></td>
										<td><?php echo ($call_number) ? $call_number : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Publisher'); ?></td>
										<td><?php echo $publisher_name ?> : <?php echo $publish_place ?>., <?php echo $publish_year ?></td>
									</tr>
									<tr>
										<td><?php echo __('Collation'); ?></td>
										<td><?php echo ($collation) ? $collation : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Language'); ?></td>
										<td><?php echo $language_name ?></td>
									</tr>
									<tr>
										<td><?php echo __('ISBN/ISSN'); ?></td>
										<td><?php echo ($isbn_issn) ? $isbn_issn : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Classification'); ?></td>
										<td><?php echo ($classification) ? $classification : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Content Type'); ?></td>
										<td><?php echo ($content_type) ? $content_type : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Media Type'); ?></td>
										<td><?php echo ($media_type) ? $media_type : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Carrier Type'); ?></td>
										<td><?php echo ($carrier_type) ? $carrier_type : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Edition'); ?></td>
										<td><?php echo ($edition) ? $edition : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Subject(s)'); ?></td>
										<td><?php echo ($subjects) ? $subjects : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Specific Detail Info'); ?></td>
										<td><?php echo ($spec_detail_info) ? $spec_detail_info : '-'; ?></td>
									</tr>
									<tr>
										<td><?php echo __('Statement of Responsibility'); ?></td>
										<td><?php echo ($sor) ? $sor : '-';  ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingTwo">
						<h4 class="panel-title">
							<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
								<i class="fa fa-check icon_3"></i> <?php echo __('Availability'); ?>
							</a>
						</h4>
					</div>
					<div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo" aria-expanded="false" style="height: 0px;">
					<div class="panel-body">
					<?php echo ($availability) ? $availability : '<p class="s-alert">'.__('No copy data').'</p>'; ?>
					</div>
					</div>
				</div><br>
				<div class="author-box">
					<div class="author-box-left"><i class="fa fa-link"></i></div>
					<div class="author-box-right">		
						<h4><?php echo __('Other version/related'); ?></h4>
						<?php echo ($related) ? $related : '<p class="text-center"><font color="red">'.__('No other version available').'</font></p>'; ?>
					</div>
				</div>
				<!-- <div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingThree">
						<h4 class="panel-title">
							<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
								<i class="fa fa-link icon_3"></i><?php echo __('Other version/related'); ?>
							</a>
						</h4>
					</div>
					<div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree" aria-expanded="false" style="height: 0px;">
						<div class="panel-body">
							<?php echo ($related) ? $related : '<p class="text-center"><font color="red">'.__('No other version available').'</font></p>'; ?>
						</div>
					</div>
				</div> -->
			</div>
			<?php if(isset($_SESSION['mid'])) : ?>
			<h4><i class="fa fa-comments-o"></i> <?php echo __('Comments'); ?></h4>
			<?php echo showComment($biblio_id); ?>
			<?php endif; 
			} ?>
		</div>
	</div>
</div>
<script src="<?php echo JWB; ?>jquery.elevatezoom.min.js"></script>
<script type="text/javascript">
	$('#book_cover').elevateZoom({
		zoomType: "lens",
		lensShape: "round",
		lensSize: 200
	});
	function put_on_the_basket(v){
		var action = 'remove';
		var basket = $('.basket.label').html();
		if($("#biblioCheck" + v).prop("checked")){
			action = 'add';
			if (basket == '') $('.basket.label').html(1);
			else $('.basket.label').html(parseInt(basket) + 1);
		} else if (basket == 1) $('.basket.label').html('');
			else $('.basket.label').html(parseInt(basket) - 1);
		$.post("index.php?p=member", {coll: v, act: action, putonbasket: "1"}).done(function(data){
			if(data != ''){
				alert(data);
			}
		});
	}
</script>