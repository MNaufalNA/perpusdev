<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>TES LDAP</title>
</head>
<body>
<form action="" method="POST">
<input type="text" name="uname" placeholder="Username" required>
<input type="password" name="passwd" placeholder="Password" required>
<input type="submit" name="submit">
</form>
</body>
</html>

<?php 
if(isset($_POST['submit'])){
	$domain = 'setneg.go.id';
	$user = 'ldap.perpus';
	$pass = 'Begal@tng0';
	$ldapconfig['host'] = '192.168.1.78';
	$ldapconfig['port'] = 389;
	$ldapconfig['basedn'] = 'dc=setneg,dc=go,dc=id';

	$ds = ldap_connect($ldapconfig['host'], $ldapconfig['port']);
	ldap_set_option($ds, LDAP_OPT_PROTOCOL_VERSION, 3);
	ldap_set_option($ds, LDAP_OPT_REFERRALS, 0);

	$dn = 'ou=Aplikasi,ou=KEMSETNEG,'.$ldapconfig['basedn'];
	$aBind = ldap_bind($ds, $user.'@'.$domain, 'Begal@tng0');
	//$aBind = @ldap_bind($ds, trim($_POST['uname']), trim($_POST['passwd']));
	if(!$aBind){
		echo 'Could not binding admin';
	}else{
		$uBind = ldap_bind($ds, trim($_POST['uname']), trim($_POST['passwd']));
		if(!$uBind){
			echo 'Could not binding user';
		}else{//180004738
			$isUser = ldap_search($ds, $ldapconfig['basedn'], '(sAMAccountName=180004738)', array('cn', 'displayName', 'memberOf', 'department', 'mail'));
			$_entries = ldap_get_entries($ds, $isUser);
			if($isUser){
				echo "<pre>";
				print_r($_entries);
			}else{
				echo 'salah';
			}	
		}	
	}
	
	ldap_close($ds);	
}

?>