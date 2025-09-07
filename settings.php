<?php
include('db_connexion.php');

$choix = $_POST['table'];

 switch($choix)
{

 case'enregistrement':

   $datedebut = $_POST['date_debut'];
   $datefin   = $_POST['date_fin'];
   $id        = $_POST['id'];

   $reponse_requete  = $bdd->prepare("UPDATE settings SET date_debut=?, date_fin=? where settings.id_date=?");
   $reponse_requete->execute(array($datedebut,$datefin,$id)); 
   echo'Operation reussie!';

 break;


 case'historique':

        
    $reponse = $bdd->query('SELECT * FROM settings');
                        
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
    echo " {$my_array} ";
 break;



}




?>