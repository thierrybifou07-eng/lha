<?php
try {
    //connexion database
    $bdd = new PDO('mysql:host=localhost;dbname=db_lha', 'root', 'ertzus');

} catch (\Exception $e) {
       echo 'Error when connected to the database';

}
