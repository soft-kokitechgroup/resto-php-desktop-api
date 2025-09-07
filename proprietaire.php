<?php
include('db_connexion.php');

$choix = $_POST['table'];

switch($choix)
{

case'ajouter_proprietaire':

$reponse = json_decode($_POST['data']);
$compt = 0;

if(!empty($_FILES['avatar']['name'] and !empty($_FILES['cni']['name']) )) 
{
    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif','pdf');
    $extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
    $length = 3;
    $namefile = bin2hex(random_bytes($length));
    if(in_array($extensionUpload, $extensionsValides)) 
    {
        $chemin = "photo/".$namefile.".".$extensionUpload;
        $resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $chemin);
        if($resultat) 
        {
                $file_name = $namefile.".".$extensionUpload;

        } else {
            echo"Erreur durant l'importation de votre photo";
            $compt++;
        }
    } 
    else 
    {
        echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
        $compt++;
    }


    $extensionUpload = strtolower(substr(strrchr($_FILES['cni']['name'], '.'), 1));
           $length = 3;
           $namefile2 = bin2hex(random_bytes($length));
           if(in_array($extensionUpload, $extensionsValides)) 
           {
               $chemin = "photo/".$namefile2.".".$extensionUpload;
               $resultat = move_uploaded_file($_FILES['cni']['tmp_name'], $chemin);
               if($resultat) 
               {
                   $file_name2 = $namefile2.".".$extensionUpload;
                   

               } else {
                   echo"Erreur durant l'importation de votre photo ou fichier";
                   $compt++;
               }
           } 
           else 
           {
               echo"Votre fichier  doit être au format jpg, jpeg, gif, jfif ou png ou pdf";
               $compt++;
           }
           

           if ($compt != 0)
            {
            echo "Une image ou plusieurs nont pas ete importes";
            }
            else 
            {
            
                $requete  = $bdd->prepare("INSERT INTO proprietaire VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
                $requete->execute(array(NULL,trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$file_name2,$file_name)); 
                echo'Proprietaire Ajouté avec success!';
     
            }


    
}
else
{
    echo"Entrez une image du proprietaire et la photocopie de sa CNI";
    // $requete  = $bdd->prepare("INSERT INTO produits VALUES (?,?,?,?,?,?,?,?)");
    // $requete->execute(array(NULL,trim($_POST['nom_prod']),$_POST['prix'],$_POST['prix_cons'],$_POST['description_prod'],$_POST['quantite_prod'],"", $result_search_categorie['id_cat'])); 
    // echo'produit Ajouté avec success!';
}

break;


case'lister_proprietaire':

    $reponse = $bdd->query('SELECT * FROM proprietaire');
                        
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
    echo " {$my_array} ";

break;



case'modifier_proprietaire':
     
    $id_prop = $_POST['id_prop'];
    $reponse = json_decode($_POST['data']);
    $compt = 0;
    

    // if(isset($_FILES['avatar']['name']) and !empty($_FILES['avatar']['name'])) 
    // {
    //     $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
    //     $extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
    //     $length = 3;
    //     $namefile = bin2hex(random_bytes($length));
    //     if(in_array($extensionUpload, $extensionsValides)) 
    //     {
    //         $chemin = "photo/".$namefile.".".$extensionUpload;
    //         $resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $chemin);
    //         if($resultat) 
    //         {
    //             $file_name = $namefile.".".$extensionUpload;
    //             $reponse_requete  = $bdd->prepare("UPDATE proprietaire SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?  , photocopie=? , avatar=? WHERE id_prop =?");
    //             $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),"",$file_name, $id_prop)); 
    //             echo'Modification effectuée!';

    //         } else {
    //             echo"Erreur durant l'importation de votre photo";
    //         }
    //     } 
    //     else 
    //     {
    //         echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
    //     }
        
    // }
    // else
    // {
    //     $reponse_requete  = $bdd->prepare("UPDATE proprietaire SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?  WHERE id_prop =?");
    //     $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$id_prop)); 
    //     echo'Modification effectuée sans photo!'; 
        
    // }


    if ((isset($_FILES['avatar']['name']) && !empty($_FILES['avatar']['name'])) || (isset($_FILES['cni']['name']) && !empty($_FILES['cni']['name']))) {
        $extensionsValides = array('jpg', 'jpeg', 'gif', 'png', 'jfif', 'pdf');
        
        // Traitement de la nouvelle image de avatar
        if (isset($_FILES['avatar']['name']) && isset($_FILES['cni']['name']))  {
            $extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
            $length = 3;
            $namefile = bin2hex(random_bytes($length));
            if (in_array($extensionUpload, $extensionsValides)) {
                $chemin = "photo/" . $namefile . "." . $extensionUpload;
                $resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $chemin);
                if ($resultat) {
                    $file_name = $namefile . "." . $extensionUpload;
                } else {
                    echo "Erreur durant l'importation de votre photo de avatar";
                    $compt++;
                }
            } else {
                echo "Votre photo de avatar doit être au format jpg, jpeg, gif, jfif, png ou pdf";
                $compt++;
            }
    
            $extensionUpload = strtolower(substr(strrchr($_FILES['cni']['name'], '.'), 1));
            $length = 3;
            $namefile2 = bin2hex(random_bytes($length));
            if (in_array($extensionUpload, $extensionsValides)) {
                $chemin = "photo/" . $namefile2 . "." . $extensionUpload;
                $resultat = move_uploaded_file($_FILES['cni']['tmp_name'], $chemin);
                if ($resultat) {
                    $file_name2 = $namefile2 . "." . $extensionUpload;
                } else {
                    echo "Erreur durant l'importation de votre photo ou fichier CNI";
                    $compt++;
                }
            } else {
                echo "Votre fichier CNI doit être au format jpg, jpeg, gif, jfif, png ou pdf";
                $compt++;
            }
    
            if ($compt != 0) {
                echo "Une image ou plusieurs n'ont pas été importées.";
            } else {
                $reponse_requete  = $bdd->prepare("UPDATE proprietaire SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?  , photocopie=? , profil=? WHERE id_prop =?");
                $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$file_name2,$file_name, $id_prop)); 
                echo'Modification avec les 2 photos effectuée!';
            }
        } elseif (isset($_FILES['cni']['name'])) {
         
            $extensionUpload = strtolower(substr(strrchr($_FILES['cni']['name'], '.'), 1));
            $length = 3;
            $namefile2 = bin2hex(random_bytes($length));
            if (in_array($extensionUpload, $extensionsValides)) {
                $chemin = "photo/" . $namefile2 . "." . $extensionUpload;
                $resultat = move_uploaded_file($_FILES['cni']['tmp_name'], $chemin);
                if ($resultat) {
                    $file_name2 = $namefile2 . "." . $extensionUpload;
                } else {
                    echo "Erreur durant l'importation de votre photo ou fichier CNI";
                    $compt++;
                }
            } else {
                echo "Votre fichier CNI doit être au format jpg, jpeg, gif, jfif, png ou pdf";
                $compt++;
            }
    
            if ($compt != 0) {
             echo "Une image ou plusieurs n'ont pas été importées.";
            } else {
                $reponse_requete  = $bdd->prepare("UPDATE proprietaire SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?  , photocopie=?  WHERE id_prop =?");
                $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$file_name2, $id_prop)); 
                echo'Modification avec CNI effectuée!';
            }
             
        }
        else{
    
            $extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
            $length = 3;
            $namefile = bin2hex(random_bytes($length));
            if (in_array($extensionUpload, $extensionsValides)) {
                $chemin = "photo/" . $namefile . "." . $extensionUpload;
                $resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $chemin);
                if ($resultat) {
                    $file_name = $namefile . "." . $extensionUpload;
                } else {
                    echo "Erreur durant l'importation de votre photo de avatar";
                    $compt++;
                }
            } else {
                echo "Votre photo de avatar doit être au format jpg, jpeg, gif, jfif, png ou pdf";
                $compt++;
            }
    
            if ($compt != 0) {
                echo "Une image ou plusieurs n'ont pas été importées.";
               } else {
                $reponse_requete  = $bdd->prepare("UPDATE proprietaire SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=? , profil=? WHERE id_prop =?");
                $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$file_name, $id_prop)); 
                echo'Modification avec profil effectuée!';
               }
    
        }
    
    } else {
        // Aucune image n'a été envoyée, effectuer la modification sans image
        $reponse_requete  = $bdd->prepare("UPDATE proprietaire SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?  WHERE id_prop =?");
        $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$id_prop)); 
        echo'Modification effectuée sans photo!'; 
    }
    


    
    break;


}

?>