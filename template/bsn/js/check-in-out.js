$(".member").click(function(){
	// alert("Member clicked");
	TweenLite.to($("body"),1,{css:{left:750}, ease:Power2.easeOut});
});

$(".non-member").click(function(){
	// alert("Non member clicked");
	TweenLite.to($("body"),1,{css:{right:750}, ease:Power2.easeOut});
});

$(".info").click(function() {
	// alert($(this).text());
	TweenLite.to($(".pop-up.confirm"),1,{css:{top:500}, ease:Power2.easeOut});
});

$(".cancel").click(function() {
	TweenLite.to($(".pop-up.confirm"),1,{css:{top:1000}, ease:Power2.easeIn});
});

$(".accept").click(function() {
	TweenLite.to($(".pop-up.survey"),1,{css:{top:500}, ease:Power2.easeIn});
});

$(document).ready(function() {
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
  	}).on('success.form.bv', function(e) {
  		// Prevent form submission
        e.preventDefault();

        // Get the form instance
        var $form = $(e.target);

        // Get the BootstrapValidator instance
        var bv = $form.data('bootstrapValidator');

        // Use Ajax to submit form data
        $.post($form.attr('action'), $form.serialize(), function(result) {
            console.log(result);
        }, 'json');
    });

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
  	}).on('success.form.bv', function(e) {
  		// Prevent form submission
        e.preventDefault();

        // Get the form instance
        var $form = $(e.target);

        // Get the BootstrapValidator instance
        var bv = $form.data('bootstrapValidator');

        // Use Ajax to submit form data
        $.post($form.attr('action'), $form.serialize(), function(result) {
            console.log(result);
        }, 'json');
    });
});

$(".btn-survey").click(function() {
  TweenLite.to($(".pop-up"),1,{css:{top:1000}, ease:Power2.easeIn});
});

$("form").submit(function(){
  if ($(this).attr("id") == "non-member") {
    if ( $("#non-member #nama").val() == '' || $("#non-member #institusi").val() == '' || $("#non-member #keperluan").val() == '' || $("#non-member #no-hp").val() == '' || $("#non-member #email").val() == '' || $("#non-member #alamat").val() == '') {
      return;
    }
  } else {
    if ($("#member #nip").val() == '' || $("#member #keperluan").val() == '' || $("#member #no-hp").val() == '' || $("#member #email").val() == '' || $("#member #alamat").val() == '') {
      return;
    }
  }
    
	if ($(this).attr("id") == "non-member") {
	    $("#check-out.wrapper").css("left","1500px");
	    $(".pop-up").css("left","1500px");
	}

  TweenLite.to($("body"),1,{css:{bottom:490}, ease:Power2.easeOut});
	setTimeout(function() {
	    $("#check-out.wrapper").css("left","0");
		$(".pop-up").css("left","0");
		$("body").css("right","-750px");
	}, 1000);
});