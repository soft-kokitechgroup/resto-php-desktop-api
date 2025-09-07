<?php
include('db_connexion.php');

$pseudo = $_POST['pseudo']; 

  
 $searchidentifiant = $bdd->prepare('SELECT pseudo FROM users where pseudo = ?');
 $searchidentifiant->execute(array($pseudo));
 $result_searchidentifiant = $searchidentifiant->fetch();

 if($result_searchidentifiant)
 {
   echo'cet identifiant existe déja veiller utiliser un autre identifiant';
 }
 else
 {
    echo $pseudo ;
 }


?>