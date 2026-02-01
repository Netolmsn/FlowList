<?php
$h = password_hash('123456', PASSWORD_DEFAULT);
var_dump($h);
var_dump(password_verify('123456', $h));
?>
