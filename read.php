<?php
require_once ('config/db.php');
var_dump($bdd);
$query = $bdd->query('select * from contacts');
var_dump($query);
?>