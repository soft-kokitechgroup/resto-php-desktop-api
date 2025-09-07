<?php
 
 include('db_connexion.php');


$choix = $_POST['table'];

switch($choix)
{
    case'lister_ets':
        $reponse = $bdd->query('SELECT * FROM etablissement');
                            
        $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                        
        $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                        
        echo " {$my_array} ";

    break;

    case'nbre_ets':
        $reponse =  $bdd->query('SELECT COUNT(id_ets) as nbre_ets FROM etablissement');                   
        $resultat = $reponse->fetch();
        $result   = $resultat['nbre_ets'];           
        // $my_array = json_encode($result, JSON_PRETTY_PRINT );
         echo $result ;
         
    break;
    
    case'lister_gerant':
        $reponse = $bdd->query('SELECT * FROM gerant');
                            
        $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                        
        $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                        
        echo " {$my_array} ";

    break;


}
?>
   
