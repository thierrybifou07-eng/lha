<?php
//call connexion to the database
require_once ('config/db.php');

//query table contacts
$query = $bdd->query('select * from contacts');

//get all data from contacts table
$contacts = $query->fetchAll();

//traitement of data
foreach ($contacts as $key => $contact) {
  $id = $contact['id'];
  $name = $contact['nom'];
    $email = $contact['email'];
    $address = $contact['adresse'];
    var_dump("id: $id, nom: $name, email: $email, adresse: $address");
    }
?>