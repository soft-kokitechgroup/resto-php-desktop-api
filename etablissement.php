<?php

include('db_connexion.php');
 $choix = $_POST['table'];

  switch($choix)
 {
     case'enregistrer':

       $reponse = json_decode($_POST['data']);
       $compt = 0;
       $id_ets = 1;


       if(!empty($_FILES['logo']['name'])) 
       {
           $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');


           $extensionUpload = strtolower(substr(strrchr($_FILES['logo']['name'], '.'), 1));
           $length = 3;
           $namefile1 = bin2hex(random_bytes($length));
           if(in_array($extensionUpload, $extensionsValides)) 
           {
               $chemin = "photo/".$namefile1.".".$extensionUpload;
               $resultat = move_uploaded_file($_FILES['logo']['tmp_name'], $chemin);
               if($resultat) 
               {
                   $file_name1 = $namefile1.".".$extensionUpload;
               } else {
                   echo"Erreur durant l'importation de votre fichier";
                   $compt++;
               }
           } 
           else 
           {
               echo"Votre fichier  doit être au format jpg ou jpg ou png";
               $compt++;
           }

           if ($compt != 0) {
               echo "Une image ou plusieurs nont pas ete importes";
           }
           else {
               
            //    $reponse_requete  = $bdd->prepare("INSERT INTO etablissement VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            //    $status = $reponse_requete->execute(array(NULL,trim($reponse->nom_ets),trim($reponse->satuts_ets),trim($reponse->immatriculation_ets),trim($reponse->numero_contri),"",trim($reponse->numero_registre),"",trim($reponse->num_declaration),"",trim($reponse->telephone),"",trim($reponse->cycle_commercial),"")); 
            //    echo'Enregistrement reussi!';

               $reponse_requete  = $bdd->prepare("UPDATE etablissement SET nom_ets = ?,satuts_ets =? ,immatriculation_ets=?, numero_contri = ? , numero_registre=?,num_declaration=?, telephone= ? , cycle_commercial=? where id_ets = ? ");
               $status = $reponse_requete->execute(array(trim($reponse->nom_ets),trim($reponse->satuts_ets),trim($reponse->immatriculation_ets),trim($reponse->numero_contri),trim($reponse->numero_registre),trim($reponse->num_declaration),trim($reponse->telephone),trim($reponse->cycle_commercial),$id_ets)); 
               echo'Enregistrement reussi!';
           }
           
       }
       else
       {
        $reponse_requete  = $bdd->prepare("UPDATE etablissement SET nom_ets = ?,satuts_ets =? ,immatriculation_ets=?, numero_contri = ? , numero_registre=?,num_declaration=?, telephone= ? , cycle_commercial=? where id_ets = ? ");
        $status = $reponse_requete->execute(array(trim($reponse->nom_ets),trim($reponse->satuts_ets),trim($reponse->immatriculation_ets),trim($reponse->numero_contri),trim($reponse->numero_registre),trim($reponse->num_declaration),trim($reponse->telephone),trim($reponse->cycle_commercial),$id_ets)); 
        echo'Enregistrement reussi!';
       }



















    
    //    if(!empty($_FILES['numero_contribuable']['name']) and !empty($_FILES['numero_Registre_commerce']['name']) and !empty($_FILES['numero_declaration']['name']) and !empty($_FILES['avatar']['name']) and !empty($_FILES['logo']['name'])) 
    //    {
    //        $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif','pdf');


    //        $extensionUpload = strtolower(substr(strrchr($_FILES['numero_contribuable']['name'], '.'), 1));
    //        $length = 3;
    //        $namefile1 = bin2hex(random_bytes($length));
    //        if(in_array($extensionUpload, $extensionsValides)) 
    //        {
    //            $chemin = "photo/".$namefile1.".".$extensionUpload;
    //            $resultat = move_uploaded_file($_FILES['numero_contribuable']['tmp_name'], $chemin);
    //            if($resultat) 
    //            {
    //                $file_name1 = $namefile1.".".$extensionUpload;
    //            } else {
    //                echo"Erreur durant l'importation de votre fichier";
    //                $compt++;
    //            }
    //        } 
    //        else 
    //        {
    //            echo"Votre fichier  doit être au format pdf";
    //            $compt++;
    //        }

    //        $extensionUpload = strtolower(substr(strrchr($_FILES['numero_Registre_commerce']['name'], '.'), 1));
    //        $length = 3;
    //        $namefile2 = bin2hex(random_bytes($length));
    //        if(in_array($extensionUpload, $extensionsValides)) 
    //        {
    //            $chemin = "photo/".$namefile2.".".$extensionUpload;
    //            $resultat = move_uploaded_file($_FILES['numero_Registre_commerce']['tmp_name'], $chemin);
    //            if($resultat) 
    //            {
    //                $file_name2 = $namefile2.".".$extensionUpload;
                   

    //            } else {
    //                echo"Erreur durant l'importation de votre fichier";
    //                $compt++;
    //            }
    //        } 
    //        else 
    //        {
    //            echo"Votre fichier  doit être au format pdf";
    //            $compt++;
    //        }

    //        $extensionUpload = strtolower(substr(strrchr($_FILES['numero_declaration']['name'], '.'), 1));
    //        $length = 3;
    //        $namefile3 = bin2hex(random_bytes($length));
    //        if(in_array($extensionUpload, $extensionsValides)) 
    //        {
    //            $chemin = "photo/".$namefile3.".".$extensionUpload;
    //            $resultat = move_uploaded_file($_FILES['numero_declaration']['tmp_name'], $chemin);
    //            if($resultat) 
    //            {
    //                $file_name3 = $namefile3.".".$extensionUpload;
                   

    //            } else {
    //                echo"Erreur durant l'importation de votre fichier";
    //                $compt++;
    //            }
    //        } 
    //        else 
    //        {
    //            echo"Votre fichier  doit être au format pdf";
    //            $compt++;
    //        }



    //        $extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
    //        $length = 3;
    //        $namefile4 = bin2hex(random_bytes($length));
    //        if(in_array($extensionUpload, $extensionsValides)) 
    //        {
    //            $chemin = "photo/".$namefile3.".".$extensionUpload;
    //            $resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $chemin);
    //            if($resultat) 
    //            {
    //                $file_name4 = $namefile4.".".$extensionUpload;
                   

    //            } else {
    //                echo"Erreur durant l'importation de votre photo";
    //                $compt++;
    //            }
    //        } 
    //        else 
    //        {
    //            echo"Votre photo doit être au format jpg";
    //            $compt++;
    //        }



    //        $extensionUpload = strtolower(substr(strrchr($_FILES['logo']['name'], '.'), 1));
    //        $length = 3;
    //        $namefile5 = bin2hex(random_bytes($length));
    //        if(in_array($extensionUpload, $extensionsValides)) 
    //        {
    //            $chemin = "photo/".$namefile3.".".$extensionUpload;
    //            $resultat = move_uploaded_file($_FILES['logo']['tmp_name'], $chemin);
    //            if($resultat) 
    //            {
    //                $file_name5 = $namefile5.".".$extensionUpload;
                   

    //            } else {
    //                echo"Erreur durant l'importation de votre photo";
    //                $compt++;
    //            }
    //        } 
    //        else 
    //        {
    //            echo"Votre photo doit être au format jpg";
    //            $compt++;
    //        }




    //        if ($compt != 0) {
    //            echo "Une image ou plusieurs nont pas ete importes";
    //        }
    //        else {
               
    //            $reponse_requete  = $bdd->prepare("INSERT INTO etablissement VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    //            $status = $reponse_requete->execute(array(NULL,trim($reponse->nom_ets),trim($reponse->satuts_ets),trim($reponse->immatriculation_ets),trim($reponse->numero_contri),$file_name1,trim($reponse->numero_registre),$file_name2,trim($reponse->num_declaration),$file_name3,trim($reponse->telephone),$file_name4,trim($reponse->cycle_commercial),$file_name5)); 
    //            echo'Enregistrement reussi!';
    //        }
           
    //    }
    //    else
    //    {
    //            echo"Entrez une image";
    //    }

      break;

 }


?>