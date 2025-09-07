<?php
 
 include('db_connexion.php');
 $choix = $_POST['table'];

 switch($choix)
{

    case'lister_etablissement':

        $reponse = $bdd->query('SELECT * FROM etablissement');
                            
        $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                        
        $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                        
        echo " {$my_array} ";
    break;



    case'lister_proprietaire':

        $reponse = $bdd->query('SELECT * FROM proprietaire');
                            
        $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                        
        $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                        
        echo " {$my_array} ";
    
    break;



    case'lister_gerant':

        $reponse = $bdd->query('SELECT * FROM gerant');
                            
        $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                        
        $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                        
        echo " {$my_array} ";
    
    break;







}









?>