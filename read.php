<?php

//call connexion to the database
require_once ('config/db.php');

//query table contacts
$contact = $bdd->query('select * from contacts');



//traitement of data
/*foreach ($contacts as $key => $contact) {
  $id = $contact['id'];
  $name = $contact['nom'];
    $email = $contact['email'];
    $address = $contact['adresse'];
    var_dump("id: $id, nom: $name, email: $email, adresse: $address");
    lha*/
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List de contacts</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="btn btn-success btn sm">
             <a href="" >Nouveau contact</a>
        </div>
<div class="col">
<table class="table table-responsive table-hover table-striped">
    <thead class="bg-primary text-light">
        <tr>
            <th>#</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Adresse</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($contact as $key => $contacts) { ?>
        <tr>
            <td><?= ++$key ?></td>
            <td><?= $contacts['nom'] ?></td>
            <td><?= $contacts['email'] ?></td>
            <td><?= $contacts['adresse'] ?></td>
            <td class="btn btn-warning btn-sm">Edit</td>
        </tr>
        <?php }?>
    </tbody>
</table>
    </div>
</body>
</html>