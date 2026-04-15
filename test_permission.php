<?php
var_dump('is_dir = '.getcwd().'/test');
echo '<br/>';
var_dump(is_dir(getcwd().'/test'));
echo '<br/>';
var_dump('is_writable = ');
echo '<br/>';
var_dump(is_writable(getcwd().'/test'));
echo '<br/>';
?>