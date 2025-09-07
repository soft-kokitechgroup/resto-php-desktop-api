<?php
include('db_connexion.php');

$choix = $_POST['table'];

switch($choix)
{

case'ajouter_gerant':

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
            
                $requete  = $bdd->prepare("INSERT INTO gerant VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
                $requete->execute(array(NULL,trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$file_name2,$file_name)); 
                echo'Gerant Ajouté avec success!';
     
            }


    
}
else
{
    echo"Entrez une image du proprietaire et la photocopie de sa CNI";
    
}

break;


case'modifier_gerant':
     
//     $id_gerant = $_POST['id_gerant'];
//     $reponse = json_decode($_POST['data']);
//     $compt = 0;
    
//    echo $_FILES['profil']['name'];
// //    die();

//     if(isset($_FILES['profil']['name']) and !empty($_FILES['profil']['name']) or isset($_FILES['cni']['name']) and !empty($_FILES['cni']['name']) ) 
//     {
//         $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
//         $extensionUpload = strtolower(substr(strrchr($_FILES['profil']['name'], '.'), 1));
//         $length = 3;
//         $namefile = bin2hex(random_bytes($length));
//         if(in_array($extensionUpload, $extensionsValides)) 
//         {
//             $chemin = "photo/".$namefile.".".$extensionUpload;
//             $resultat = move_uploaded_file($_FILES['profil']['tmp_name'], $chemin);
//             if($resultat) 
//             {
//                 $file_name = $namefile.".".$extensionUpload;
                

//             } else {
//                 echo"Erreur durant l'importation de votre photo";
//                 $compt++;
//             }
//         } 
//         else 
//         {
//             echo"Votre photo de doit être au format jpg, jpeg, gif, jfif ou png";
//             $compt++;
//         }



//         $extensionUpload = strtolower(substr(strrchr($_FILES['cni']['name'], '.'), 1));
//            $length = 3;
//            $namefile2 = bin2hex(random_bytes($length));
//            if(in_array($extensionUpload, $extensionsValides)) 
//            {
//                $chemin = "photo/".$namefile2.".".$extensionUpload;
//                $resultat = move_uploaded_file($_FILES['cni']['tmp_name'], $chemin);
//                if($resultat) 
//                {
//                    $file_name2 = $namefile2.".".$extensionUpload;
                   

//                } else {
//                    echo"Erreur durant l'importation de votre photo ou fichier";
//                    $compt++;
//                }
//            } 
//            else 
//            {
//                echo"Votre fichier  doit être au format jpg, jpeg, gif, jfif ou png ou pdf";
//                $compt++;
//            }
           

//            if ($compt != 0)
//             {
//             echo "Une image ou plusieurs nont pas ete importes";
//             }
//             else 
//             {
            
//                 $reponse_requete  = $bdd->prepare("UPDATE gerant SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?,photocopie=?,profil=? WHERE id_gerant =?");
//                 $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$file_name2,$file_name, $id_gerant)); 
//                 echo'Modification effectuée!';
     
//             }

        
//     }
//     else
//     {
//         $reponse_requete  = $bdd->prepare("UPDATE gerant SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?  WHERE id_gerant =?");
//         $status = $reponse_requete->execute(array(trim($reponse->nom),trim($reponse->prenom),trim($reponse->cni),trim($reponse->identifiant),trim($reponse->date_nais),trim($reponse->lieu),trim($reponse->profession),trim($reponse->telephone),trim($reponse->adresse),$id_gerant)); 
//         echo'Modification effectuée sans photo!'; 
        
//     }




$id_gerant = $_POST['id_gerant'];
$reponse = json_decode($_POST['data']);
$compt = 0;

if ((isset($_FILES['profil']['name']) && !empty($_FILES['profil']['name'])) || (isset($_FILES['cni']['name']) && !empty($_FILES['cni']['name']))) {
    $extensionsValides = array('jpg', 'jpeg', 'gif', 'png', 'jfif', 'pdf');
    
    // Traitement de la nouvelle image de profil
    if (isset($_FILES['profil']['name']) && isset($_FILES['cni']['name']))  {
        $extensionUpload = strtolower(substr(strrchr($_FILES['profil']['name'], '.'), 1));
        $length = 3;
        $namefile = bin2hex(random_bytes($length));
        if (in_array($extensionUpload, $extensionsValides)) {
            $chemin = "photo/" . $namefile . "." . $extensionUpload;
            $resultat = move_uploaded_file($_FILES['profil']['tmp_name'], $chemin);
            if ($resultat) {
                $file_name = $namefile . "." . $extensionUpload;
            } else {
                echo "Erreur durant l'importation de votre photo de profil";
                $compt++;
            }
        } else {
            echo "Votre photo de profil doit être au format jpg, jpeg, gif, jfif, png ou pdf";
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
            $reponse_requete = $bdd->prepare("UPDATE gerant SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?,photocopie= ?,profil=? WHERE id_gerant =?");
            $status = $reponse_requete->execute(array(trim($reponse->nom), trim($reponse->prenom), trim($reponse->cni), trim($reponse->identifiant), trim($reponse->date_nais), trim($reponse->lieu), trim($reponse->profession), trim($reponse->telephone), trim($reponse->adresse), $file_name2, $file_name, $id_gerant));
            echo 'Modification effectuée!';
        }
    } elseif (isset($_FILES['cni']['name'])) {
        // Utilisation de l'image de profil existante ou traitement sans image de profil
        // $file_name = ...; // Remplacez ceci par la logique appropriée
        // echo("rien des deux existe");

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
         $reponse_requete = $bdd->prepare("UPDATE gerant SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?,photocopie=? WHERE id_gerant =?");
         $status = $reponse_requete->execute(array(trim($reponse->nom), trim($reponse->prenom), trim($reponse->cni), trim($reponse->identifiant), trim($reponse->date_nais), trim($reponse->lieu), trim($reponse->profession), trim($reponse->telephone), trim($reponse->adresse), $file_name2, $id_gerant));
         echo 'Modification cni effectuée!';
        }
         
    }
    else{

        $extensionUpload = strtolower(substr(strrchr($_FILES['profil']['name'], '.'), 1));
        $length = 3;
        $namefile = bin2hex(random_bytes($length));
        if (in_array($extensionUpload, $extensionsValides)) {
            $chemin = "photo/" . $namefile . "." . $extensionUpload;
            $resultat = move_uploaded_file($_FILES['profil']['tmp_name'], $chemin);
            if ($resultat) {
                $file_name = $namefile . "." . $extensionUpload;
            } else {
                echo "Erreur durant l'importation de votre photo de profil";
                $compt++;
            }
        } else {
            echo "Votre photo de profil doit être au format jpg, jpeg, gif, jfif, png ou pdf";
            $compt++;
        }

        if ($compt != 0) {
            echo "Une image ou plusieurs n'ont pas été importées.";
           } else {
            $reponse_requete = $bdd->prepare("UPDATE gerant SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?,profil=? WHERE id_gerant =?");
            $status = $reponse_requete->execute(array(trim($reponse->nom), trim($reponse->prenom), trim($reponse->cni), trim($reponse->identifiant), trim($reponse->date_nais), trim($reponse->lieu), trim($reponse->profession), trim($reponse->telephone), trim($reponse->adresse), $file_name, $id_gerant));
            echo 'Modification profil effectuée!';
           }

    }

    // Traitement de la nouvelle image de CNI
    // $compt =0;
    // if (isset($_FILES['cni']['name']) && !empty($_FILES['cni']['name'])) {
    //     $extensionUpload = strtolower(substr(strrchr($_FILES['cni']['name'], '.'), 1));
    //     $length = 3;
    //     $namefile2 = bin2hex(random_bytes($length));
    //     if (in_array($extensionUpload, $extensionsValides)) {
    //         $chemin = "photo/" . $namefile2 . "." . $extensionUpload;
    //         $resultat = move_uploaded_file($_FILES['cni']['tmp_name'], $chemin);
    //         if ($resultat) {
    //             $file_name2 = $namefile2 . "." . $extensionUpload;
    //         } else {
    //             echo "Erreur durant l'importation de votre photo ou fichier CNI";
    //             $compt++;
    //         }
    //     } else {
    //         echo "Votre fichier CNI doit être au format jpg, jpeg, gif, jfif, png ou pdf";
    //         $compt++;
    //     }
    // } else {
    //     // Utilisation de l'image de CNI existante ou traitement sans image de CNI
    //     // $file_name2 = ...; // Remplacez ceci par la logique appropriée
    // }

    // if ($compt != 0) {
    //     echo "Une image ou plusieurs n'ont pas été importées.";
    // } else {
    //     $reponse_requete = $bdd->prepare("UPDATE gerant SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?,photocopie=?,profil=? WHERE id_gerant =?");
    //     $status = $reponse_requete->execute(array(trim($reponse->nom), trim($reponse->prenom), trim($reponse->cni), trim($reponse->identifiant), trim($reponse->date_nais), trim($reponse->lieu), trim($reponse->profession), trim($reponse->telephone), trim($reponse->adresse), $file_name2, $file_name, $id_gerant));
    //     echo 'Modification effectuée!';
    // }
} else {
    // Aucune image n'a été envoyée, effectuer la modification sans image
    $reponse_requete = $bdd->prepare("UPDATE gerant SET nom=?,prenom=?,cni=?,identifiant=?,date_nais=?,lieu=?,profession=?,telephone=?, adresse=?  WHERE id_gerant =?");
    $status = $reponse_requete->execute(array(trim($reponse->nom), trim($reponse->prenom), trim($reponse->cni), trim($reponse->identifiant), trim($reponse->date_nais), trim($reponse->lieu), trim($reponse->profession), trim($reponse->telephone), trim($reponse->adresse), $id_gerant));
    echo 'Modification effectuée sans image!';
}



    
    break;




}







?>