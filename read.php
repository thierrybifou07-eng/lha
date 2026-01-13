<?php
require_once ('config/db.php');
$query = $bdd->query('select * from contacts');
$contacts = $query->fetchAll();

foreach ($contacts as $key => $contact) {
   var_dump($contact);
   die()
}
?>