var btn_home = $("#button-home"),
	btn_checkin = $("#button-checkin"),
	btn_non_member = $("#button-nonmember"),
	member = $("#member"),
	non_member = $("#non-member"),
	non_member_new = $("#non-member-new"),
	non_member_old = $("#non-member-old"),
	checked = $("#checked"),
	confirm = $(".confirm"),
	survey = $(".survey"),
	caption = $("#caption"),
	page_caption = $("#pagecaption"),
	logo = $("#logo"),
	backbutton = $("#backbutton"),
	notification = $("#notification"),
	checkin_time;

function clear_form_content() {
	$("#member [id='nip']").val("");
	$("#member [id='keperluan']").val("");
	$("#non-member [id='nama']").val("");
	$("#non-member [id='institusi']").val("");
	$("#non-member [id='keperluan']").val("");
	$("#non-member [id='no-hp']").val("");
	$("#non-member [id='email']").val("");
	$("#non-member [id='alamat']").val("");
  	$('.form-control-feedback').hide();
    $('input[name="keperluan[]"]').removeAttr('checked');
	$('input[placeholder="Lainya"]').attr('disabled','disabled');
	$('input[placeholder="Lainya"]').val('')
	$('form#non-member-yes button[type="submit"]').html('Cari')
}

$("#member input, #non-member input").click(function(){$("button").removeAttr("disabled")});

function back() {
	var capt = caption.text();
	caption.text("Buku Tamu");
	if (capt != caption.text()) {		
		page_caption.text(capt);
	}
	caption.css("top",90);
	page_caption.css("top",0);
	TweenLite.to(backbutton,1,{css:{left:830, rotation:0}, ease:Power2.easeOut});
	TweenLite.to(page_caption,1,{css:{top:-90}, ease:Power2.easeOut});
	TweenLite.to(caption,1,{css:{top:0}, ease:Power2.easeOut});
	TweenLite.to(btn_checkin,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(btn_non_member,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(checked,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(member,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(non_member,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(non_member_new,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(non_member_old,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(survey,1.5,{css:{left:750}, ease:Power2.easeOut});	
	TweenLite.to(confirm,1.5,{css:{left:750}, ease:Power2.easeOut});	

	clear_form_content();
}

$(window).load(function(){
	TweenLite.to(caption,2,{css:{top:0},delay:1, ease:Power2.easeOut});
	TweenLite.to(logo,2,{css:{top:0},delay:1, ease:Power2.easeOut});
	TweenLite.to($("#maskot"),2,{css:{left:20},delay:1.5, ease:Power2.easeOut});  
	TweenLite.to(btn_home,2,{css:{left:0},delay:2, ease:Power2.easeOut});

	$('input[value="Lainnya"]').click(function(event){
		if($('input[value="Lainnya"]').prop('checked')){
	    	$('input#lainnya').removeAttr('disabled');
		} else {
			$('input#lainnya').attr('disabled','disabled');
			$('input#lainnya').val('')
	    }
	});

	$('input[value="Lain-lain"]').click(function(event){
		if($('input[value="Lain-lain"]').prop('checked')){
	    	$('input#lain-lain').removeAttr('disabled');
		} else {
			$('input#lain-lain').attr('disabled','disabled');
			$('input#lain-lain').val('')
	    }
	});

	$('#member').bootstrapValidator({
		message: '',feedbackIcons: {
			valid: 'glyphicon glyphicon-ok',
			invalid: 'glyphicon glyphicon-remove',
			validating: 'glyphicon glyphicon-refresh'
		},fields: {
			'nip': {container: '#nip',validators: {notEmpty: {message: ''}}},
			'keperluan': {container: '#keperluan',validators: {notEmpty: {message: ''}}},
			'no-hp': {container: '#no-hp',validators: {notEmpty: {message: ''}}},
			'email': {container: '#email',validators: {notEmpty: {message: ''}}},
			'alamat': {container: '#alamat',validators: {notEmpty: {message: ''}}}
		}
	});
	// .on('success.form.bv', function(e) {
	// 	// Prevent form submission
	// 	  e.preventDefault();

	// 	  // Get the form instance
	// 	  var $form = $(e.target);

	// 	  // Get the BootstrapValidator instance
	// 	  var bv = $form.data('bootstrapValidator');

	// 	  // Use Ajax to submit form data
	// 	  $.post($form.attr('action'), $form.serialize(), function(result) {
	// 	      console.log(result);
	// 	  }, 'json');
 	//		});

	$('#non-member').bootstrapValidator({
		message: '',feedbackIcons: {
			valid: 'glyphicon glyphicon-ok',
			invalid: 'glyphicon glyphicon-remove',
			validating: 'glyphicon glyphicon-refresh'
		},fields: {
			'nama': {container: '#nama',validators: {notEmpty: {message: ''}}},
			'institusi': {container: '#institusi',validators: {notEmpty: {message: ''}}},
	  	'keperluan': {container: '#keperluan',validators: {notEmpty: {message: ''}}},
	  	'no-hp': {container: '#no-hp',validators: {notEmpty: {message: ''}}},
			'email': {container: '#email',validators: {notEmpty: {message: ''}}},
			'alamat': {container: '#alamat',validators: {notEmpty: {message: ''}}}
		}
	});

	$("#checked table").DataTable({
      "lengthMenu": [[15], [15]],
      "lengthChange": false,
      "bInfo" : false,
      "oLanguage": { "sSearch": "" }
    });
    $(".dataTables_filter input").addClass("form-control col-md-6");
    $(".dataTables_filter input").attr("placeholder","Cari nama");
});

backbutton.click(function() {
	back();
}); 

$(".button.check-in").click(function() {
	page_caption.text("Check In");
	TweenLite.to(backbutton,1,{css:{left:650, rotation:-360}, ease:Power2.easeOut});
	TweenLite.to(page_caption,1,{css:{top:0}, ease:Power2.easeOut});
	TweenLite.to(caption,1,{css:{top:90}, ease:Power2.easeOut});
	TweenLite.to(btn_checkin,1.5,{css:{left:0}, ease:Power2.easeOut});
});

$(".button.check-out").click(function() {
	page_caption.text("Check Out");
	TweenLite.to(backbutton,1,{css:{left:650, rotation:-360}, ease:Power2.easeOut});
	TweenLite.to(page_caption,1,{css:{top:0}, ease:Power2.easeOut});
	TweenLite.to(caption,1,{css:{top:90}, ease:Power2.easeOut});
	TweenLite.to(checked,1.5,{css:{left:0}, ease:Power2.easeOut});
});

$(".button.member").click(function() {
	page_caption.text("Member Check In");
	TweenLite.to(caption,1,{css:{top:0}, ease:Power2.easeOut});
	TweenLite.to(page_caption,1,{css:{top:-90}, ease:Power2.easeOut});
	TweenLite.to(member,1.5,{css:{left:0}, ease:Power2.easeOut});
});

$(".button.non-member").click(function() {
	page_caption.text("Non Member Check In");
	TweenLite.to(btn_non_member,1.5,{css:{left:0}, ease:Power2.easeOut});
});

$(".button.non-member-new").click(function() {
	page_caption.text("Non Member Check In");
	TweenLite.to(non_member_new,1.5,{css:{left:0}, ease:Power2.easeOut});
});

$(".button.non-member-old").click(function() {
	page_caption.text("Non Member Check In");
	TweenLite.to(caption,1,{css:{top:0}, ease:Power2.easeOut});
	TweenLite.to(page_caption,1,{css:{top:-90}, ease:Power2.easeOut});
	TweenLite.to(non_member_old,1.5,{css:{left:0}, ease:Power2.easeOut});
});

$(".button.non-member-old-found").click(function() {
	// page_caption.text("Non Member Check In");
	TweenLite.to(caption,1,{css:{top:0}, ease:Power2.easeOut});
	TweenLite.to(page_caption,1,{css:{top:-90}, ease:Power2.easeOut});
	TweenLite.to(non_member_old,1.5,{css:{left:0}, ease:Power2.easeOut});
});

$(".info").click(function() {
	TweenLite.to(confirm,1,{css:{left:0}, ease:Power2.easeOut});
	checkin_time = $(this).children('.checkin-time').text();
});

$(".cancel").click(function() {
	TweenLite.to(confirm,1,{css:{left:750}, ease:Power2.easeIn});
});

$(".accept").click(function() {
	TweenLite.to(survey,1,{css:{left:0}, ease:Power2.easeIn});
});

$(".survey button").click(function() {
	if ($(this).hasClass("pesan")) {	
		back();

		notification.show();
		var tl = new TimelineLite();
		tl.to(notification,0.25,{css:{opacity:1}, ease:Power2.easeIn})
			.to(notification,3.25,{css:{opacity:0}, ease:Power2.easeIn});
		setTimeout(function() {
			notification.hide();
		},3500);
	}
});
