<?php

include('db_connexion.php');

$choix = $_POST['table'];

switch($choix)
{

case'ajouter_produit':

    $datetime = date("Y-m-d H:i:s");

    $search_produit = $bdd->prepare("SELECT * FROM produits WHERE nom_prod = ?");
    $search_produit->execute(array(trim($_POST['nom_prod'])));
    $result_search_produit = $search_produit->fetch();


    if($result_search_produit)
    {
        echo'Le produit existe déjà!'; 
    }
    else
    {

        $search_categorie= $bdd->prepare("SELECT * FROM categories WHERE nom_cat= ?");
        $search_categorie->execute(array(trim($_POST['nom_cat'])));
        $result_search_categorie = $search_categorie->fetch();

        if($result_search_categorie)
        {
            // echo'La catégorie existe déjà!'; 


            if(!empty($_FILES['image_prod']['name'])) 
                {
                    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
                    $extensionUpload = strtolower(substr(strrchr($_FILES['image_prod']['name'], '.'), 1));
                    $length = 3;
                    $namefile = bin2hex(random_bytes($length));
                    if(in_array($extensionUpload, $extensionsValides)) 
                    {
                        $chemin = "photo/".$namefile.".".$extensionUpload;
                        $resultat = move_uploaded_file($_FILES['image_prod']['tmp_name'], $chemin);
                        if($resultat) 
                        {
                            $file_name = $namefile.".".$extensionUpload;

                                $requete  = $bdd->prepare("INSERT INTO produits VALUES (?,?,?,?,?,?,?,?)");
                                $requete->execute(array(NULL,trim($_POST['nom_prod']),trim($_POST['prix']),$_POST['prix_cons'],$_POST['description_prod'],trim($_POST['quantite_prod']),$file_name, $result_search_categorie['id_cat'])); 
                                echo'produit Ajouté avec success!';
                                // debut historique  des entrees

                                $seach_id_prod = $bdd->query("SELECT * fROM produits ORDER BY id_prod DESC");
                                $result_seach_id_prod = $seach_id_prod->fetch();

                                $insert_entre_stock = $bdd->prepare("INSERT INTO entre_stock VALUES (?,?,?,?,?)");
                                $insert_entre_stock->execute(array(NULL,$result_seach_id_prod['id_prod'],$_POST['id_user'],$_POST['quantite_prod'],$datetime));
                                

                               // fin 
            
                        } else {
                            echo"Erreur durant l'importation de votre photo";
                        }
                    } 
                    else 
                    {
                        echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
                    }
                    
                }
                else
                {
                    // echo"Entrez une image";
                                 $requete  = $bdd->prepare("INSERT INTO produits VALUES (?,?,?,?,?,?,?,?)");
                                 $requete->execute(array(NULL,trim($_POST['nom_prod']),$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],"", $result_search_categorie['id_cat']));
                                 echo'produit Ajouté avec success!';

                                 // debut historique  des entrees

                                $seach_id_prod = $bdd->query("SELECT * fROM produits ORDER BY id_prod DESC");
                                $result_seach_id_prod = $seach_id_prod->fetch();

                                $insert_entre_stock = $bdd->prepare("INSERT INTO entre_stock VALUES (?,?,?,?,?)");
                                $insert_entre_stock->execute(array(NULL,$result_seach_id_prod['id_prod'],$_POST['id_user'],$_POST['quantite_prod'],$datetime));
                                
                                
                               // fin 
                               
                }

        }

        else
        {
            $insert_categorie = $bdd->prepare("INSERT INTO categories VALUES (?,?,?)");
            $insert_categorie->execute(array(NULL,trim($_POST['nom_cat']),""));

            $seach_id_categorie = $bdd->query("SELECT * fROM categories ORDER BY id_cat DESC");
            $result_seach_id_categorie = $seach_id_categorie->fetch();

                    if(!empty($_FILES['image_prod']['name'])) 
                {
                    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
                    $extensionUpload = strtolower(substr(strrchr($_FILES['image_prod']['name'], '.'), 1));
                    $length = 3;
                    $namefile = bin2hex(random_bytes($length));
                    if(in_array($extensionUpload, $extensionsValides)) 
                    {
                        $chemin = "photo/".$namefile.".".$extensionUpload;
                        $resultat = move_uploaded_file($_FILES['image_prod']['tmp_name'], $chemin);
                        if($resultat) 
                        {
                            $file_name = $namefile.".".$extensionUpload;

                                $requete  = $bdd->prepare("INSERT INTO produits VALUES (?,?,?,?,?,?,?,?)");
                                $requete->execute(array(NULL,trim($_POST['nom_prod']),$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],$file_name, $result_seach_id_categorie['id_cat'])); 
                                echo'produit Ajouté avec success!';


                                // debut historique  des entrees

                                $seach_id_prod = $bdd->query("SELECT * fROM produits ORDER BY id_prod DESC");
                                $result_seach_id_prod = $seach_id_prod->fetch();

                                $insert_entre_stock = $bdd->prepare("INSERT INTO entre_stock VALUES (?,?,?,?,?)");
                                $insert_entre_stock->execute(array(NULL,$result_seach_id_prod['id_prod'],$_POST['id_user'],$_POST['quantite_prod'],$datetime));
                                
                                
                               // fin 
            
                        } else {
                            echo"Erreur durant l'importation de votre photo";
                        }
                    } 
                    else 
                    {
                        echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
                    }
                    
                }
                else
                {
                    // echo"Entrez une image";
                                $requete  = $bdd->prepare("INSERT INTO produits VALUES (?,?,?,?,?,?,?,?)");
                                $requete->execute(array(NULL,trim($_POST['nom_prod']),$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],"", $result_seach_id_categorie['id_cat'])); 
                                echo'produit Ajouté avec success!';


                                // debut historique  des entrees

                                $seach_id_prod = $bdd->query("SELECT * fROM produits ORDER BY id_prod DESC");
                                $result_seach_id_prod = $seach_id_prod->fetch();

                                $insert_entre_stock = $bdd->prepare("INSERT INTO entre_stock VALUES (?,?,?,?,?)");
                                $insert_entre_stock->execute(array(NULL,$result_seach_id_prod['id_prod'],$_POST['id_user'],$_POST['quantite_prod'],$datetime));
                                
                                
                               // fin 
                }

        }



    }

   
break;

// lister produits

case'lister_produits':

    $reponse = $bdd->query('SELECT * FROM produits,categories WHERE produits.id_cat = categories.id_cat AND id_prod ORDER BY id_prod DESC');
                        
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
    echo " {$my_array} ";

break;

// lister categories

case'lister_categories':

    $reponse = $bdd->query('SELECT * FROM categories');
                        
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
    echo " {$my_array} ";

break;


// entrée en stock

case'add_stock':

        $datetime = date("Y-m-d H:i:s");

        $search_product= $bdd->prepare("SELECT * FROM produits WHERE nom_prod= ?");
        $search_product->execute(array(trim($_POST['nom_prod'])));
        $result_search_product = $search_product->fetch();

        if($result_search_product)
        {
              $new_quantite = intval($result_search_product['quantite_prod']) + intval($_POST['quantite_prod']);

              $insert_entre_stock = $bdd->prepare("INSERT INTO entre_stock VALUES (?,?,?,?,?)");
              $insert_entre_stock->execute(array(NULL,$result_search_product['id_prod'],$_POST['id_user'],$_POST['quantite_prod'],$datetime));


              $update_qte = $bdd->prepare("UPDATE produits SET quantite_prod = ? WHERE id_prod = ?");
              $update_qte->execute(array($new_quantite,$result_search_product['id_prod']));

              echo('Entée Effectuée!');

        }

break;


case'modifier_produit':

    $id_prod = $_POST['id_prod'];
     
    $search_produit = $bdd->prepare("SELECT * FROM produits WHERE nom_prod = ?");
    $search_produit->execute(array(trim($_POST['nom_prod'])));
    $result_search_produit = $search_produit->fetch();
    
    
    if($result_search_produit)
    {
        $search_categorie= $bdd->prepare("SELECT * FROM categories WHERE nom_cat= ?");
        $search_categorie->execute(array(trim($_POST['nom_cat'])));
        $result_search_categorie = $search_categorie->fetch();
    
        if($result_search_categorie)
        {
            // echo'La catégorie existe déjà!'; 
    
    
            if(!empty($_FILES['image_prod']['name'])) 
                {
                    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
                    $extensionUpload = strtolower(substr(strrchr($_FILES['image_prod']['name'], '.'), 1));
                    $length = 3;
                    $namefile = bin2hex(random_bytes($length));
                    if(in_array($extensionUpload, $extensionsValides)) 
                    {
                        $chemin = "photo/".$namefile.".".$extensionUpload;
                        $resultat = move_uploaded_file($_FILES['image_prod']['tmp_name'], $chemin);
                        if($resultat) 
                        {
                            $file_name = $namefile.".".$extensionUpload;
    
                                $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ? ");
                                $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
                                echo'Modification Réussie!';
            
                        } else {
                            echo"Erreur durant l'importation de votre photo";
                        }
                    } 
                    else 
                    {
                        echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
                    }
                    
                }
                else
                {
                    // echo"Entrez une image";
                                 $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                                 $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
                                 echo'Modification Réussie!';
                }
    
        }
    
        else
        {
            $insert_categorie = $bdd->prepare("INSERT INTO categories VALUES (?,?,?)");
            $insert_categorie->execute(array(NULL,$_POST['nom_cat'],""));
    
            $seach_id_categorie = $bdd->query("SELECT * fROM categories ORDER BY id_cat DESC");
            $result_seach_id_categorie = $seach_id_categorie->fetch();
    
                    if(!empty($_FILES['image_prod']['name'])) 
                {
                    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
                    $extensionUpload = strtolower(substr(strrchr($_FILES['image_prod']['name'], '.'), 1));
                    $length = 3;
                    $namefile = bin2hex(random_bytes($length));
                    if(in_array($extensionUpload, $extensionsValides)) 
                    {
                        $chemin = "photo/".$namefile.".".$extensionUpload;
                        $resultat = move_uploaded_file($_FILES['image_prod']['tmp_name'], $chemin);
                        if($resultat) 
                        {
                            $file_name = $namefile.".".$extensionUpload;
    
                                $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                                $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
                                echo'Modification Réussie!';
            
                        } else {
                            echo"Erreur durant l'importation de votre photo";
                        }
                    } 
                    else 
                    {
                        echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
                    }
                    
                }
                else
                {
                    // echo"Entrez une image";
                                $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                                $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
                                echo'Modification Réussie!';
                }
    
        }
    
    }
    else 
    {
        // echo("rechercher nom trouvé");
    
    
        $search_categorie= $bdd->prepare("SELECT * FROM categories WHERE nom_cat= ?");
        $search_categorie->execute(array(trim($_POST['nom_cat'])));
        $result_search_categorie = $search_categorie->fetch();
    
        if($result_search_categorie)
        {
            // echo'La catégorie existe déjà!'; 
    
    
            if(!empty($_FILES['image_prod']['name'])) 
                {
                    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
                    $extensionUpload = strtolower(substr(strrchr($_FILES['image_prod']['name'], '.'), 1));
                    $length = 3;
                    $namefile = bin2hex(random_bytes($length));
                    if(in_array($extensionUpload, $extensionsValides)) 
                    {
                        $chemin = "photo/".$namefile.".".$extensionUpload;
                        $resultat = move_uploaded_file($_FILES['image_prod']['tmp_name'], $chemin);
                        if($resultat) 
                        {
                            $file_name = $namefile.".".$extensionUpload;
    
                                $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ? ");
                                $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
                                echo'Modification Réussie!';
            
                        } else {
                            echo"Erreur durant l'importation de votre photo";
                        }
                    } 
                    else 
                    {
                        echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
                    }
                    
                }
                else
                {
                    // echo"Entrez une image";
                                 $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                                 $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
                                 echo'Modification Réussie!';
                }
    
        }
    
        else
        {
            $insert_categorie = $bdd->prepare("INSERT INTO categories VALUES (?,?,?)");
            $insert_categorie->execute(array(NULL,$_POST['nom_cat'],""));
    
            $seach_id_categorie = $bdd->query("SELECT * fROM categories ORDER BY id_cat DESC");
            $result_seach_id_categorie = $seach_id_categorie->fetch();
    
                    if(!empty($_FILES['image_prod']['name'])) 
                {
                    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
                    $extensionUpload = strtolower(substr(strrchr($_FILES['image_prod']['name'], '.'), 1));
                    $length = 3;
                    $namefile = bin2hex(random_bytes($length));
                    if(in_array($extensionUpload, $extensionsValides)) 
                    {
                        $chemin = "photo/".$namefile.".".$extensionUpload;
                        $resultat = move_uploaded_file($_FILES['image_prod']['tmp_name'], $chemin);
                        if($resultat) 
                        {
                            $file_name = $namefile.".".$extensionUpload;
    
                                $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                                $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
                                echo'Modification Réussie!';
            
                        } else {
                            echo"Erreur durant l'importation de votre photo";
                        }
                    } 
                    else 
                    {
                        echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
                    }
                    
                }
                else
                {
                    // echo"Entrez une image";
                                $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , quantite_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                                $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
                                echo'Modification Réussie!';
                }
    
        }
        
    }

break;

// supprimer produit 

case'supprimer_produit': 

    $delete_prod = $bdd->prepare("DELETE FROM produits WHERE produits.id_prod = ?");
    $delete_prod->execute(array($_POST['id_prod']));
    echo('Suppression Réussie!');

break;




}




      
         

    

?>