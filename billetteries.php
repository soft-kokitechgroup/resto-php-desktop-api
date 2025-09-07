<?php
include('db_connexion.php');

$choix = $_POST['table'];

 switch($choix)
{

 case'modifier_pu':

   $pu_enfants   = $_POST['pu_enfants'];
   $pu_adultes   = $_POST['pu_adultes'];
   $id           = $_POST['id'];

   $reponse_requete  = $bdd->prepare("UPDATE billetterie SET pu_enfant=?, pu_adulte=? where id_billet=?");
   $reponse_requete->execute(array($pu_enfants,$pu_adultes,$id)); 
   echo'Operation reussie!';

 break;


 case'lister_pu':

        
    $reponse = $bdd->query('SELECT * FROM billetterie');
                        
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
    echo " {$my_array} ";
 break;


 case'lister_tickets':

    //  $date = $_POST['date'];

     $reponse = $bdd->query("SELECT * FROM tickets where LEFT(date,8) = '${_POST['date']}' order by id_ticket DESC ");
                        
     $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
     $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
     echo " {$my_array} ";

 break;



 case'imprimer_ticket':

   //  $date = $_POST['date'];

    $reponse = $bdd->query("SELECT * FROM tickets  order by id_ticket DESC ");
                       
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                   
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                   
    echo " {$my_array} ";

break;



 case'enregistrement_ticket':

    $count_ticket = $bdd->query("SELECT  COUNT(id_ticket) as nbre_ticket FROM tickets");
    $result_count_ticket = $count_ticket->fetch();
    $maxid = $result_count_ticket['nbre_ticket'] + 1;
    $reference = "EAP0".$maxid;

    $nbre_enfant   = $_POST['nbre_enfant'];
    $pu1           = $_POST['pu1'];
    $pt1           = $_POST['pt1'];

    $nbre_adulte   = $_POST['nbre_adulte'];
    $pu2           = $_POST['pu2'];
    $pt2           = $_POST['pt2'];

    $prix_total    = $_POST['prix_total'];
    $date          = $_POST['date'];


 
    $reponse_requete  = $bdd->prepare("INSERT INTO tickets VALUES (?,?,?,?,?,?,?,?,?,?)");
    $reponse_requete->execute(array(NULL,$reference,$nbre_enfant,$pu1,$pt1,$nbre_adulte,$pu2,$pt2,$prix_total,$date )); 
    echo'Enregistrement reussi!';

 
 break;
 



 


}




?>