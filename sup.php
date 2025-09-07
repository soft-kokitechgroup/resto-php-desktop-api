<?php
 include('db_connexion.php');

       
    $requete = $bdd->prepare('DELETE FROM mes_commandes WHERE  id_cmd = ? ');
            
    $status = $requete->execute( array($_POST['_id']) );
            
   //  $resultat = ( ( $status == 1)?("ok"):("error") );
            
   //  echo $resultat; 
   echo'suppression reussi';
     

?>