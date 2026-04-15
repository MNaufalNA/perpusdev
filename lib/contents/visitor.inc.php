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
if (!defined('INDEX_AUTH')) die("can not access this file directly");
elseif (INDEX_AUTH != 1) die("can not access this file directly");

$allowed_counter_ip = array('127.0.0.1');
$remote_addr = $_SERVER['REMOTE_ADDR'];
$confirmation = 0;

foreach ($allowed_counter_ip as $ip) 
{
// change wildcard
  $ip = preg_replace('@\*$@i', '.', $ip);
  if ($ip == $remote_addr || $_SERVER['HTTP_HOST'] == 'localhost' || preg_match("@$ip@i", $ip)) {
    $confirmation = 1;
  }
}

if (!$confirmation) 
{
  header ("location: index.php");
}

// start the output buffering for main content
ob_start();

define('INSTITUTION_EMPTY', 11);

function get_user_checkin()
{
  global $dbs;
  $_t = '<table width="100%" border="0" cellpadding="0"><thead><td>1</td><td>2</td></thead><tfoot><td>1</td><td>2</td></tfoot><tbody>';
  $query = $dbs->query("SELECT member_id, member_name, checkin_time FROM visitor_count WHERE checkout_time IS NULL AND checkin_date LIKE '".date('Y-m-d')."'");
  if ($query->num_rows > 0) {
    while ($row = $query->fetch_assoc()) {
      $bg = is_numeric($row['member_id']) ? 'bg-member' : 'bg-non-member';
      $_t .= '<tr style="text-align: center;" class="info '.$bg.'"><td class="member-name">'.$row["member_name"].'</td><td class="checkin-time">'.$row["checkin_time"].'</td></tr>';
    }
  }
  $_t .= '</tbody></table>';
  return $_t;
}

if (isset($_POST['counter'])) 
{
  // if (trim($_POST['nip']) == '' || trim($_POST[''])) 
  // {
  //   die();
  // }
  // $member_name = 'Guest';
  // $photo = 'person.png';
  // $expire = 0;
  // // sleep for a while
  // // sleep(1);

  /**
   * Set nomor antrean
   */
  function setAntrean()
  {
    global $dbs;
    $query = $dbs->query("SELECT * FROM visitor_count WHERE need LIKE '%konsultasi%' AND checkin_date = '".date('Y-m-d')."'");
    return $query->num_rows + 1;
  }

  /**
   * Insert counter data to database
   */
  function setCounter($str_member_ID) 
  {
    global $dbs, $member_name, $photo, $expire;
    // check if ID exists
    if ($str_member_ID == '') {
      return FALSE;
    }

    $query = $dbs->query("SELECT member_id, member_name FROM visitor_count WHERE checkin_date = CURDATE() AND checkout_time IS NULL");
    while ($row = $query->fetch_assoc()) {
      if (isset($_POST['nip']) && !empty($_POST['nip'])) 
        if ($_POST['nip'] == $row['member_id']) 
          return 'already';
      elseif (isset($_POST['nama']) && !empty($_POST['nama'])) 
        if ($_POST['nama'] == $row['member_name']) 
          return 'already';
    }

    $query = $dbs->query("SELECT member_name FROM visitor_count WHERE checkin_date = '".date('Y-m-d')."'");
    while ($row = $query->fetch_assoc()) {
      if (isset($_POST['nip']) && !empty($_POST['nip'])) {
        $_q = $dbs->query("SELECT *, IF(TO_DAYS('".date('Y-m-d')."')>TO_DAYS(expire_date), 1, 0) AS is_expire FROM member WHERE member_id='$str_member_ID'");
        $_d = $_q->fetch_assoc();
        if ($_d['member_name'] == $row['member_name']) 
          return 'already';
      }
      elseif (isset($_POST['nama'])) 
        if ($_POST['nama'] == $row['member_name']) 
          return 'already';
    }
    
    // if member is already registered
    if ($_POST['form'] == 'member' ) 
    {
      if (empty($_POST['nip']) || !isset($_POST['keperluan'])) {
        return FALSE;
      }

      $str_member_ID = $dbs->escape_string($_POST['nip']);
      $_q = $dbs->query("SELECT *, IF(TO_DAYS('".date('Y-m-d')."')>TO_DAYS(expire_date), 1, 0) AS is_expire FROM member WHERE member_id='$str_member_ID'");
      $_d = $_q->fetch_assoc();
      if ($_d['is_expire'] == 1) 
      {
        $expire = 1;
      }
      if ($_q->num_rows > 0) {        
        $photo          = trim($_d['member_image'])?trim($_d['member_image']):'person.png';
        $member_id      = $_d['member_id'];
        $member_name    = $_d['member_name'];
        $_member_name   = preg_replace("/'/", "\'", $member_name);
        $_institution   = $dbs->escape_string(trim($_d['inst_name']))?$dbs->escape_string(trim($_d['inst_name'])):null;
        $_need          = $dbs->escape_string(trim(implode(', ', $_POST['keperluan'])));
        $_antrean       = preg_grep( "/konsultasi/i", $_POST['keperluan']) ? setAntrean() : 'NULL';
        $_gender        = $dbs->escape_string(trim($_d['gender']));
        $_user_group    = 'Internal user';
        $_phone         = $dbs->escape_string(trim($_d['member_phone']))?$dbs->escape_string(trim($_d['member_phone'])):NULL;
        $_email         = $dbs->escape_string(trim($_d['member_email']))?$dbs->escape_string(trim($_d['member_email'])):NULL;
        $_education     = NULL;
        $_address       = $dbs->escape_string(trim($_d['member_address']))?$dbs->escape_string(trim($_d['member_address'])):NULL;
          
        $_checkin_date  = date('Y-m-d');
        $_checkin_time  = date('H:i:s');
        $_i             = $dbs->query("INSERT INTO visitor_count (member_id, member_name, institution, need, antrean, gender, user_group, user_phone, user_email, user_recent_education, user_address, checkin_date, checkin_time) VALUES ('$member_id','$member_name','$_institution','$_need',$_antrean,b'$_gender','$_user_group','$_phone','$_email','$_education','$_address','$_checkin_date','$_checkin_time')");
      } else {
        return 'not found';
      }
    } 
    elseif ($_POST['form'] == 'non-member') 
    {
      // non member 
      if ($_POST['nama'] == '' || $_POST['institusi'] == '' || !isset($_POST['keperluan']) || !isset($_POST['jenis-kelamin']) || $_POST['kelompok'] == '' || $_POST['no-hp'] == '' || $_POST['email'] == '' || $_POST['pendidikan'] == '' || $_POST['alamat'] == '' || !isset($_POST['keperluan'][0])) {
        return FALSE;
      }

      $_member_name   = $dbs->escape_string(trim($_POST['nama']));
      $_institution   = $dbs->escape_string(trim($_POST['institusi']));
      $_need          = $dbs->escape_string(trim(implode(', ',$_POST['keperluan'])));
      $_antrean       = preg_grep( "/konsultasi/i", $_POST['keperluan']) ? setAntrean() : 'NULL';
      $_gender        = $_POST['jenis-kelamin'];
      $_user_group    = $dbs->escape_string(trim($_POST['kelompok']));
      $_phone         = $dbs->escape_string(trim($_POST['no-hp']));
      $_email         = $dbs->escape_string(trim($_POST['email']));
      $_education     = $dbs->escape_string(trim($_POST['pendidikan']));
      $_address       = $dbs->escape_string(trim($_POST['alamat']));
      $_checkin_date  = date('Y-m-d');
      $_checkin_time  = date('H:i:s');

      $_i             = $dbs->query("INSERT INTO visitor_count (member_name, institution, need, antrean, gender, user_group, user_phone, user_email, user_recent_education, user_address, checkin_date, checkin_time) VALUES ('$_member_name','$_institution','$_need',$_antrean,b'$_gender','$_user_group','$_phone','$_email','$_education','$_address','$_checkin_date','$_checkin_time')");
    }
	
    elseif ($_POST['form'] == 'checkout') 
    {
      $_checkout_time = date('H:i:s');
      $_kepuasan = $_POST['kepuasan'];
      $_checkin_time = $_POST['checkin_time'];
      $_checkin_date = date('Y-m-d');
      $_subcribe = isset($_POST['subcribe'])?1:0;
      $_pesan = $_POST['pesan'];
      // UPDATE `perpusbsn`.`visitor_count` SET `kepuasan`=b'1' WHERE  `visitor_id`=86;
      $_u = $dbs->query("UPDATE visitor_count SET checkout_time='$_checkout_time', kepuasan=$_kepuasan, subcribe=$_subcribe, pesan='$_pesan' WHERE checkin_time='$_checkin_time' AND checkin_date='$_checkin_date'");
      return 'checkout';
    }
    elseif ($_POST['form'] == 'default') 
    {
      $_checkout_time = date('H:i:s');
      $_checkin_date = date('Y-m-d');
      $_u = $dbs->query("UPDATE visitor_count SET checkout_time='$_checkout_time', kepuasan=1 WHERE checkin_date='$_checkin_date' AND checkout_time IS NULL");
      return 'default';
    }

    $member_name = $_member_name;

    return true;
  }

  $form = $_POST['form'];
  $counter = setCounter($form);
  
  if ($counter === true) 
  {
    $message = 'Selamat datang <b>'.$member_name.'</b> di Perpustakaan Badan Standardisasi Nasional';
    $error = FALSE;
    if ($expire) 
    {
      $message = 'Masa aktif keanggotaan Anda sudah kadaluwarsa, tolong segera diperpanjang';
    }
  } elseif ($counter === FALSE) {
    $message = 'Silahkan isi data anda dengan benar';
    $error = TRUE;
  } elseif ($counter === 'not found') {
    $message = 'Data member tidak ditemukan';
    $error = TRUE;
  } elseif ($counter === 'checkout') {
    $message = 'Terimakasih telah mengunjungi Perpustakaan BSN';
    $error = FALSE;
  } elseif ($counter === 'already') {
    $message = 'Anda sudah melakukan checkin';
    $error = FALSE;
  } elseif ($counter === 'default') {
    $message = 'Waktunya pulang';
    $error = FALSE;
  } else {
    $message = 'Error inserting counter data to database!';
    $error = TRUE;
  }
  $table = get_user_checkin();
  echo __(json_encode(array('message' => $message, 'table' => $table, 'error' => $error)));

  exit();
}

$table = get_user_checkin();

// include visitor form template
require SB.$sysconf['template']['dir'].'/'.$sysconf['template']['theme'].'/visitor_template.php';
?>
<script type="text/javascript">
$(document).ready(function() {

  function check_keperluan_jk(){
    check = false;
    $.each($('.keperluan-non-member'), function(i, v) {
      if($('.keperluan-non-member').eq(i).is(":checked")){
        check = true;
      }
    });

    if(check == false){
      $('div.keperluan-non-member').css({"border-color": "#a94442", "border-width":"1px", "border-style":"solid", "border-radius" : "4px"});
      $('div.keperluan-non-member').css('padding', '2px');
    }else{
      $('div.keperluan-non-member').css('border', 'none');
      $('div.keperluan-non-member').css('padding', '0px');
    }

    if(!$('input[name="jenis-kelamin"]:checked').length){
      $('div.jenis-kelamin-non-member').css({"border-color": "#a94442", "border-width":"1px", "border-style":"solid", "border-radius" : "4px"});
      $('div.jenis-kelamin-non-member').css('padding', '2px');
    }else{
      $('div.jenis-kelamin-non-member').css('border', 'none');
      $('div.jenis-kelamin-non-member').css('padding', '0px');
    }
  }

  function form_error(error) {
    var field = [$("input#nama"),$("input#institusi"),$("input#no-hp"),$("input#email"),$("textarea#alamat")];
    var member_field = [$("#member #nip")];
    if (error) {
      function error_form(item) {
        if (item.val() == '') {
          item.addClass('has-error');
          item.parent('.form-group').removeClass('has-success');
          item.parent('.form-group').addClass('has-error');
          item.parent().children('i').addClass('glyphicon glyphicon-remove');
          item.parent().children('i').css('display','block');
        }
      }
      function member_error_form(item) {
        if (item.val() == '') {
          item.addClass('has-error');
          item.parent().parent('.form-group').removeClass('has-success');
          item.parent().parent('.form-group').addClass('has-error');
          item.parent().children('i').addClass('glyphicon glyphicon-remove');
          item.parent().children('i').css('display','block');
        }
      }
    } else {
      function error_form(item) {
        item.removeClass('has-error');
        item.parent('.form-group').removeClass('has-error has-success');
        item.parent().children('i').removeClass('glyphicon glyphicon-remove');
        item.parent().children('i').css('display','hide');
      }
      function member_error_form(item) {
        item.removeClass('has-error');
        item.parent().parent('.form-group').removeClass('has-error has-success');
        item.parent().children('i').removeClass('glyphicon glyphicon-remove');
        item.parent().children('i').css('display','hide');
      }
    }
    field.forEach(error_form);
    member_field.forEach(member_error_form);
    check_keperluan_jk();
  }

  function clear_form_content() {
    $("#member [id='nip']").val("");
    $("#non-member [id='nama']").val("");
    $("#non-member [id='institusi']").val("");
    $("#non-member [id='no-hp']").val("");
    $("#non-member [id='email']").val("");
    $("#pesan").val("");
    $("#non-member [id='alamat']").val("");
    $(".form-control-feedback").hide();
    $('input[name="keperluan[]"]').removeAttr('checked');
    $('input[placeholder="Lainnya"]').attr('disabled','disabled');
    $('input[placeholder="Lainnya"]').val('')
    form_error(false);
  }

  /**
   * Script for adding checkin to database
   * May not work in other template
   */
  
  var member_form = $('form');
  var visitorCounterForm = $("#visitor form");
  var defaultMsg = $('#notification p').html();
  $('#notification p').html('Please Wait ...'); 

  function generate_table(table) {
    $('#checked > div').html(table);
    $("#checked table").DataTable({
      "lengthMenu": [[15], [15]],
      "lengthChange": false,
      "bInfo" : false,
      "oLanguage": { "sSearch": "" }
    });
    $(".dataTables_filter input").addClass("form-control col-md-6");
    $(".dataTables_filter input").attr("placeholder","Cari nama");
  }
  visitorCounterForm.on('submit', function(e) {
    if ($(this).attr("id") != "member" && $(this).attr("id") != "non-member") {return;}

    // Show notification
    notification = $("#notification");
    notification.show();
    var tl = new TimelineLite();
    tl.to(notification,0.5,{css:{opacity:1}, ease:Power2.easeIn})
      .to(notification,2,{css:{opacity:1}, ease:Power2.easeIn})
      .to(notification,2.5,{css:{opacity:0}, ease:Power2.easeIn});
    setTimeout(function() {
      notification.hide();
    },5000);

    var theForm     = $(this);
    var formAction  = theForm.attr('action');
    var formData    = theForm.serialize();
    formData    += '&counter=true&form='+$(this).attr("id");

    // block the form
    // theForm.disableForm();

    // create AJAX request for submitting form
    e.preventDefault();
    $.ajax({ 
      url: formAction,
      type: 'POST',
      async: false,
      data: formData,
      cache: false,
      success: function(respond) {
        var message = JSON.parse(respond);
        generate_table(message.table);
        // reset counter
        $('#notification p').html(message.message);
        if (message.error) {
          $('#notification div').addClass('alert-danger');
          form_error(true);
        } else {
          $('#notification div').addClass('alert-success');
          $("#pagecaption").text("Check Out");
          clear_form_content();
          back();
        }
        setTimeout(function() { 
          $('#notification div').removeClass('alert-success');
          $('#notification div').removeClass('alert-danger');
          $('#notification p').html(defaultMsg); 
        }, 5000);
      },
      complete: function() {
      },
      error: function(){
      }
    });

    // Check out and survey
    $(".info").click(function() {
      TweenLite.to(confirm,1,{css:{left:0}, ease:Power2.easeOut});
      checkin_time = $(this).children('.checkin-time').text();
    });
  });
  $("#survey button").click(function(e) {
    var theForm     = $("form#survey");
    var formAction  = theForm.attr('action');
    var formData    = theForm.serialize()+'&kepuasan='+$(this).val()+'&checkin_time='+checkin_time+'&form=checkout&counter=true';
    // create AJAX request for submitting form
    e.preventDefault();
    if ($(this).hasClass("pesan")) {
      $("#pesan").css("display","none");
      $("#survey h3").html("APAKAH ANDA PUAS DENGAN PELAYANAN KAMI?");
      $(this).removeClass("pesan");
      $(this).removeClass("col-xs-12");
      $(this).addClass("col-xs-6");
      $(this).children("p").html(pesan);
      $("#survey button img").css("width","200px");
      $("#survey button").show();
      $.ajax({ 
        url: formAction,
        type: 'POST',
        async: false,
        data: formData,
        cache: false,
        success: function(respond) {
          var message = JSON.parse(respond);
          generate_table(message.table);
          // reset counter
          $('#notification p').html(message.message);
          $('#notification div').addClass('alert-success');
          setTimeout(function() { 
            $('#notification div').removeClass('alert-success');
            $('#notification div').removeClass('alert-danger');
            $('#notification p').html(defaultMsg); 
          }, 5000);
        },
        complete: function() {
        },
        error: function(){
        }
      });
      clear_form_content(); 
    } else {
      $("#survey h3").html("KESAN / PESAN");
      pesan = $(this).children("p").html();
      $("#pesan").css("display","block");
      $("#survey button").hide();
      $("#survey button img").css("width","0");
      $(this).show();
      $(this).children("p").html("KIRIM");
      $(this).addClass("pesan");
      $(this).addClass("col-xs-12");
      $(this).removeClass("col-xs-6");
    }

    // Check out and survey
    $(".info").click(function() {
      TweenLite.to(confirm,1,{css:{left:0}, ease:Power2.easeOut});
      checkin_time = $(this).children('.checkin-time').text();
    });
  });

  // Default checkout
  var now = new Date();
  var timeOut = new Date();
  timeOut.setHours(15);
  timeOut.setMinutes(30);
  timeOut.setSeconds(0);
  timeOut -= now;

  setTimeout(function() {
    $.post('index.php?p=visitor',{
      form: 'default',
      counter: 'true',
    }, function(data) {
      var message = JSON.parse(data);
      //generate_table(message.table);
      $('#notification p').html(message.message);
      $('#notification div').addClass('alert-success');
      notification.show();
      var tl = new TimelineLite();
      tl.to(notification,0.5,{css:{opacity:1}, ease:Power2.easeIn})
        .to(notification,2,{css:{opacity:1}, ease:Power2.easeIn})
        .to(notification,2.5,{css:{opacity:0}, ease:Power2.easeIn});
      setTimeout(function() {
        notification.hide();
      },5000);
      setTimeout(function() { 
        $('#notification div').removeClass('alert-success');
        $('#notification div').removeClass('alert-danger');
        $('#notification p').html(defaultMsg); 
        clear_form_content(); 
      }, 5000);
    });
  },timeOut);

  // 
  $('form#non-member-yes').on('submit', function(e){
    e.preventDefault();
    emailhp = $('#emailhp').val();
    $('form#non-member-yes').find('button[type="submit"]').html('Mengambil Data...');
    $.ajax({ 
      url: '<?php echo SWB; ?>lib/contents/visitor_AJAX_response.php?emailhp='+emailhp,
      type: 'GET',
      // async: false,
      // cache: false,
      dataType: "json",
      success: function(resp) {
        if(resp.status == 1){
          data = resp.data;
          $('form#non-member input#nama').val(data.member_name);
          $('form#non-member input#institusi').val(data.institution);
          if(data.gender == 0){
            $("form#non-member input[name=jenis-kelamin]").val(['0']);
          }else{
            $("form#non-member input[name=jenis-kelamin]").val(['1']);
          }
          $('form#non-member select#kelompok').val(data.user_group);
          $('form#non-member input#no-hp').val(data.user_phone);
          $('form#non-member input#email').val(data.user_email);
          $('form#non-member select#pendidikan').val(data.user_recent_education);
          $('form#non-member textarea#alamat').val(data.user_address);
          // alert('Data ditemukan, mengalihkan...');
          $('button.non-member-old-found').click();
        }else{
          alert(resp.msg);
          $('form#non-member-yes').find('button[type="submit"]').html('Cari');
        }
      },
      // complete: function() {
      //   $('form#non-member-yes').find('button[type="submit"]').html('Cari');
      // },
      error: function(){
        $('form#non-member-yes').find('button[type="submit"]').html('Cari');
      }
    });
  })
});
</script>

<!-- 
<script type="text/javascript">
$(document).ready( function() {
  // give focus to first field
  $('#memberID').focus();
  var visitorCounterForm = $('#visitorCounterForm');
  var memberForm = $("#member");
  var defaultMsg = $('#counterInfo').html();
  // register event
  member.on('submit', function(e) {
    e.preventDefault();
    // check member ID or name
    if ($.trim($('#memberID').val()) == '') {
      $('#counterInfo').html('Please fill your member ID or name');
      return false;
    }
    var theForm     = $(this);
    var formAction  = theForm.attr('action');
    var formData    = theForm.serialize();
    formData       += '&counter=true';
    // block the form
    theForm.disableForm();
    $('#counterInfo').html('Please Wait ...');
    // create AJAX request for submitting form
    $.ajax({ url: formAction,
          type: 'POST',
          async: false,
          data: formData,
          cache: false,
          success: function(respond) {
            $('#counterInfo').html(respond);
            // reset counter
            setTimeout(function() { 
              $('#visitorCounterPhoto').attr('src', './images/persons/photo.png');
              $('#counterInfo').html(defaultMsg); 
              member.enableForm().find('input[type=text]').val('');
              $('#memberID').focus();
            }, 5000);
          },
          complete: function() {
            $(this).enableForm().find('input[type=text]').val('');
            var memberImage = $('#memberImage');
            if (memberImage) {
              // update visitor photo
              var imageSRC = memberImage.data("img");
              $('#visitorCounterPhoto').attr('src', imageSRC);
            }
            $('#memberID').focus();            
          },
          error: function(){
            alert('Error inserting counter data to database!');
            $(this).enableForm().find('input[type=text]').val('');
            $('#memberID').focus();
          }

      });
  });
});
</script>
-->
<?php
// main content
$main_content = ob_get_clean();
// page title
$page_title = 'Visitor Counter | ' . $sysconf['library_name'];
require $main_template_path;
exit();
