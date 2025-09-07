<?php

 // header('Content-type:application/json;charset=utf-8');
  // include('db_connexion.php');

//   $bdd = new PDO('mysql:host=localhost;dbname=mobile','root','');
include('db_connexion.php');


//    $reponse = $bdd->query('SELECT * FROM user');
                        
//     $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
//     $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
//     echo " {$my_array} ";


// echo $_POST['my_commande'];

$datetime = date("Y-m-d H:i:s");
                 $my_commande = json_decode($_POST['my_commande'],true);
                   
                 $len = count($my_commande);
                 
                 $etat_stock = 1; // cette variable permet de savoir si le stock des different articles sont dispo
                  
                  for($i=0; $i<$len; $i++){
                  
                            $id        =  $my_commande[$i]['_id'];
                            $quantite  =  $my_commande[$i]['_quantite'];
                            $table     =  $my_commande[$i]['_table'];
                            $element   =  $my_commande[$i]['_element'];
                            
                            
                        if( ($quantite != "") and ($element != "") ){ // on verifie si il ya les element pour decrementer
                        
                        
                              if(  is_numeric($quantite)  ){ // on verifie si id et quantite sont des chiffres
                              
                              
                                    $reponse  = $bdd->prepare("SELECT quantite_prod FROM  produits WHERE nom_prod =?");
                                    $reponse->execute(array($element));
                                    $resultat = $reponse->fetchall(PDO::FETCH_ASSOC);  
                                                              
                                    $en_stock = $resultat[0]['quantite_prod']; // ici on recupere la quantite qui est en stock pour soustration
                                
               
                                    if($en_stock >= $quantite){ // on verifie si le stock est suffissant pour chaque article
                                    
                                      $etat_stock &= 0x01; // chaque fois que le stock est valide $etat_stock vaut true
                                    
                                    }
                                    else{ 
                                      
                                         $etat_stock &= 0x00; // sinon $etat_stock vaut false
                                         
                                         $article_vide[] = $element; // on renseigne les noms des articles vides
                                    
                                    }
                            }
                    }
            }
                  
                 
                 if ($etat_stock == true){ // ici on est sure que tous les articles ont des elements dans le stock
                 
                 // et on peut decrementer les articles et mettre la commande en mode 'impaye et destocke'
                 
                 
                 
                     for($i=0; $i<$len; $i++){
                     
                            $id        =  $my_commande[$i]['_id'];
                            $quantite  =  $my_commande[$i]['_quantite'];
                            $table     =  $my_commande[$i]['_table'];
                            $element   =  $my_commande[$i]['_element'];
                            
                            // if($id != "" or $table != "")
                            // {
                            
                                $reponse  = $bdd->prepare("SELECT * FROM  produits WHERE nom_prod = ? ");
                                $reponse->execute(array($element));
                                $resultat = $reponse->fetchall(PDO::FETCH_ASSOC); 
                                     
                                //var_dump($resultat);     
                                                                  
                                $en_stock = $resultat[0]['quantite_prod']; // ici on recupere la quantite qui est en stock pour soustration
                                
                                $nouveau_stock = $en_stock - $quantite;

                                $insert_sortie  = $bdd->prepare("INSERT INTO vente VALUES (?,?,?,?,?)");
                                $insert_sortie->execute(array(NULL,$id,$resultat[0]['id_prod'],intval($quantite),$datetime));
                                
                                if($nouveau_stock >= 0 ){
                                
                                  $requete = $bdd->prepare("UPDATE produits SET quantite_prod = ? WHERE  nom_prod = ? "); // on insere le nouveau stock
                                  $requete->execute(array($nouveau_stock,$element));
                               }
                           
                          //  }
                           
                     }
                     
                     $requete = $bdd->prepare("UPDATE mes_commandes SET etat = 'impaye et destocke'  WHERE ( id_cmd = :_id)");
                     $status = $requete->execute( array('_id' => $_POST['id_commande']) );
                     
                      $article_vide['message'] = "articles en stock";
                      echo json_encode($article_vide, JSON_PRETTY_PRINT);
                      
                      
                     
                 }
                 else
                 {
                   // ici on informe que les elements dans le stock sont vides
                   
                     $article_vide['message'] = "articles vides";
                 
                     echo json_encode($article_vide, JSON_PRETTY_PRINT);
                 }
                       

      
         

    

?>