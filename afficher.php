<?php

include('db_connexion.php');
   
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

                            $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ?  , image_prod = ?, id_cat = ? WHERE  id_prod = ? ");
                            $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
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
                             $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ?  , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                             $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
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

                            $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                            $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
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
                            $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ? , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                            $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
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

                            $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ?  , image_prod = ?, id_cat = ? WHERE  id_prod = ? ");
                            $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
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
                             $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ?  , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                             $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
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

                            $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ?  , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                            $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$file_name, $result_search_categorie['id_cat'],$id_prod)); 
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
                            $requete  = $bdd->prepare("UPDATE produits SET nom_prod = ? , pu =  ? , prix_cons = ? , description_prod = ?  , image_prod = ?, id_cat = ? WHERE  id_prod = ?");
                            $requete->execute(array($_POST['nom_prod'],$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],NULL, $result_search_categorie['id_cat'],$id_prod)); 
                            echo'Modification Réussie!';
            }

    }
    
}

   

        
	




?>