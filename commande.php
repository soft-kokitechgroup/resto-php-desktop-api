<?php
include('db_connexion.php');

$choix = $_POST['table'];

switch($choix)
{

        case 'my_commande':

           $date_cmd= date("Ymd");

          $count_commande = $bdd->query("SELECT  COUNT(id_cmd) as nbre_cmd FROM mes_commandes");
          $result_count_commande = $count_commande->fetch();
          $maxid = $result_count_commande['nbre_cmd'] + 1;
          $id_cmd = "CMD-".$date_cmd."-".$maxid;
            

        $requete = $bdd->prepare('INSERT INTO mes_commandes VALUES(?,?,?,?,?,?,?,?,?,?)');
        $status = $requete->execute(array(NULL,$id_cmd,$_POST['id_user'],$_POST['prenom'],$_POST['pseudo'],$_POST['intitule'],$_POST['date'], $_POST['commande'],$_POST['prix'],"impaye non destocke"));
                 
            if($status == true){

                echo "Votre commande a été enregistré à la caisse. \n\r Veuillez recuperer votre ticket de bon de commande à la caisse. ";

            }
            else{

                echo "Une erreur s'est produite lors de l'envoie de votre commande";
            }

        break;


        case'liste_commande':
             $date    =  $_POST['date'];
            $reponse  = $bdd->prepare("SELECT * FROM mes_commandes,users WHERE mes_commandes.id_user = users.id_user and etat IN ('impaye non destocke' , 'impaye et destocke') and LEFT(date,8) = ? ORDER BY id_cmd DESC");
            $reponse->execute(array($date));
  			$resultat = $reponse->fetchall(PDO::FETCH_ASSOC); 
 				  
            $data = json_encode($resultat, JSON_PRETTY_PRINT );
        
  			echo $data;
        
        break;



        case "valider_payer":
                
                $requete = $bdd->prepare("UPDATE mes_commandes SET etat = 'paye'  WHERE (reference= :_id)");
                $status = $requete->execute( array('_id' => $_POST['ref_commande']) );
          
                if($status == true){
                
                    echo "commande de reference {$_POST['ref_commande']} paye";
                }
                else
                {
                
                    echo "erreur lors de la validation";
                    
                }
                    
          break;




          case "liste_caisse":
  
            $date     =  $_POST['date'];           
            $reponse  = $bdd->prepare("SELECT * FROM mes_commandes,users WHERE mes_commandes.id_user = users.id_user and  etat = 'paye'  and LEFT(date,8) = ? ORDER BY id_cmd DESC");
            $reponse->execute(array($date));
            $resultat = $reponse->fetchall(PDO::FETCH_ASSOC); 
                           
            $data = json_encode($resultat, JSON_PRETTY_PRINT );
              
                echo $data;
          
            break;


            case "liste_creance":
  
                      
                    $reponse  = $bdd->query("SELECT * FROM  mes_commandes,users WHERE mes_commandes.id_user = users.id_user and  etat = 'dette'  and LEFT(date,8) = '${_POST['date']}' ORDER BY id_cmd");
                    
                    $resultat = $reponse->fetchall(PDO::FETCH_ASSOC); 
                       
                    $data = json_encode($resultat, JSON_PRETTY_PRINT );
                  
                    echo $data;
              
            break;



            case "creance_dette":
  
                    
                    $requete = $bdd->prepare("UPDATE mes_commandes SET etat = 'dette'  WHERE ( id_cmd = :_id)");
                    $status = $requete->execute( array('_id' => $_POST['id_commande']) );
              
                    if($status == true){
                    
                        echo "commande de reference {$_POST['reference']} en dette";
                    }
                    else
                    {
                    
                        echo "erreur lors de la validation";
                        
                    }
                    
                    
            break;


        case "supprimer_commande":
       
             $requete = $bdd->prepare('DELETE FROM mes_commandes WHERE  id_cmd = ? ');
                     
             $status = $requete->execute( array($_POST['_id']) );
                     
            //  $resultat = ( ( $status == 1)?("ok"):("error") );
                     
            //  echo $resultat; 
            echo'suppression reussi';
              
        break;




        case'valider_commande':

        //    $_POST ['id_commande'];
           echo $_POST['my_commande'];
           
        break;




//         case "valider_commande":
  
//                  $datetime = date("Y-m-d H:i:s");
//                  $my_commande = json_decode($_POST['my_commande'],true);
                   
//                  $len = count($my_commande);
                 
//                  $etat_stock = 1; // cette variable permet de savoir si le stock des different articles sont dispo
                  
//                   for($i=0; $i<$len; $i++){
                  
//                             $id        =  $my_commande[$i]['_id'];
//                             $quantite  =  $my_commande[$i]['_quantite'];
//                             $table     =  $my_commande[$i]['_table'];
//                             $element   =  $my_commande[$i]['_element'];
                            
                            
//                         if( ($id != "") and ($quantite != "") and ($table != "") ){ // on verifie si il ya les element pour decrementer
                        
                        
//                               if( is_numeric($id) and is_numeric($quantite)  ){ // on verifie si id et quantite sont des chiffres
                              
                              
//                                     $reponse  = $bdd->query("SELECT quantite_prod FROM  produits WHERE nom_prod = {$element}");
//                                           $resultat = $reponse->fetchall(PDO::FETCH_ASSOC); 
                                                              
//                                     $en_stock = $resultat[0]['quantite_prod']; // ici on recupere la quantite qui est en stock pour soustration
                                
               
//                                     if($en_stock >= $quantite){ // on verifie si le stock est suffissant pour chaque article
                                    
//                                       $etat_stock &= 0x01; // chaque fois que le stock est valide $etat_stock vaut true
                                    
//                                     }
//                                     else{ 
                                      
//                                          $etat_stock &= 0x00; // sinon $etat_stock vaut false
                                         
//                                          $article_vide[] = $element; // on renseigne les noms des articles vides
                                    
//                                     }
//                             }
//                     }
//             }
                  
                 
//                  if ($etat_stock == true){ // ici on est sure que tous les articles ont des elements dans le stock
                 
//                  // et on peut decrementer les articles et mettre la commande en mode 'impaye et destocke'
                 
                 
                 
//                      for($i=0; $i<$len; $i++){
                     
//                             $id        =  $my_commande[$i]['_id'];
//                             $quantite  =  $my_commande[$i]['_quantite'];
//                             $table     =  $my_commande[$i]['_table'];
//                             $element   =  $my_commande[$i]['_element'];
                            
//                             if($id != "" or $table != ""){
                            
//                                 $reponse  = $bdd->query("SELECT * FROM  produits WHERE nom_prod = "$element" ");
//                                 $resultat = $reponse->fetchall(PDO::FETCH_ASSOC); 
                                     
//                                 //var_dump($resultat);     
                                                                  
//                                 $en_stock = $resultat[0]['quantite_prod']; // ici on recupere la quantite qui est en stock pour soustration
                                
//                                 $nouveau_stock = $en_stock - $quantite;

//                                 $insert_sortie  = $bdd->prepare("INSERT INTO vente VALUES (?,?,?,?)");
//                                 $insert_sortie->execute(array(NULL,$resultat[0]['id_prod'],intval($quantite),$datetime));
                                
//                                 if($nouveau_stock >= 0 ){
                                
//                                   $requete = $bdd->query("UPDATE produits SET quantite_prod = {$nouveau_stock}  WHERE ( nom_prod = {$element})"); // on insere le nouveau stock
//                                }
                           
//                            }
                           
//                      }
                     
//                      $requete = $bdd->prepare("UPDATE mes_commandes SET etat = 'impaye et destocke'  WHERE ( id_cmd = :_id)");
//                      $status = $requete->execute( array('_id' => $_POST['id_commande']) );
                     
//                       $article_vide['message'] = "articles en stock";
//                       echo json_encode($article_vide, JSON_PRETTY_PRINT);
                      
                      
                     
//                  }
//                  else
//                  {
//                    // ici on informe que les elements dans le stock sont vides
                   
//                      $article_vide['message'] = "articles vides";
                 
//                      echo json_encode($article_vide, JSON_PRETTY_PRINT);
//                  }
                       
          
//         break;

}



?>