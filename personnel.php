<?php

include('db_connexion.php');

$choix = $_POST['table'];

 switch($choix)
 {
     case'enregistrement':

      $searchidentifiant = $bdd->prepare('SELECT pseudo FROM users where pseudo = ?');
      $searchidentifiant->execute(array(trim($_POST['pseudo'])));
      $result_searchidentifiant = $searchidentifiant->fetch();

      $searchcni = $bdd->prepare('SELECT num_cni FROM users where num_cni = ?');
      $searchcni->execute(array(trim($_POST['num_cni'])));
      $result_searchcni = $searchcni->fetch();

      if($result_searchidentifiant)
      {
        echo'Cet identifiant existe déja veiller utiliser un autre identifiant';
      }
      elseif ($result_searchcni)
      {
        echo'Ce numero de CNI existe déja veiller utiliser un autre';
      }
      else
      {

        $compt = 0;

        if(!empty($_FILES['img_cni_avant']['name']) and !empty($_FILES['img_cni_arriere']['name']) and !empty($_FILES['avatar']['name'])) 
        {
            $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');


            $extensionUpload = strtolower(substr(strrchr($_FILES['img_cni_avant']['name'], '.'), 1));
            $length = 3;
            $namefile1 = bin2hex(random_bytes($length));
            if(in_array($extensionUpload, $extensionsValides)) 
            {
                $chemin = "photo/".$namefile1.".".$extensionUpload;
                $resultat = move_uploaded_file($_FILES['img_cni_avant']['tmp_name'], $chemin);
                if($resultat) 
                {
                    $file_name1 = $namefile1.".".$extensionUpload;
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

            $extensionUpload = strtolower(substr(strrchr($_FILES['img_cni_arriere']['name'], '.'), 1));
            $length = 3;
            $namefile2 = bin2hex(random_bytes($length));
            if(in_array($extensionUpload, $extensionsValides)) 
            {
                $chemin = "photo/".$namefile2.".".$extensionUpload;
                $resultat = move_uploaded_file($_FILES['img_cni_arriere']['tmp_name'], $chemin);
                if($resultat) 
                {
                    $file_name2 = $namefile2.".".$extensionUpload;
                    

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

            $extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
            $length = 3;
            $namefile3 = bin2hex(random_bytes($length));
            if(in_array($extensionUpload, $extensionsValides)) 
            {
                $chemin = "photo/".$namefile3.".".$extensionUpload;
                $resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $chemin);
                if($resultat) 
                {
                    $file_name3 = $namefile3.".".$extensionUpload;
                    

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

            if ($compt != 0) {
                echo "Une image ou plusieurs nont pas ete importes";
            }
            else {
                
                $reponse_requete  = $bdd->prepare("INSERT INTO users VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                $status = $reponse_requete->execute(array(NULL,trim($_POST['nom']),trim($_POST['prenom']),$_POST['naissance'],$_POST['num_tel1'],$_POST['num_tel2'],trim($_POST['email']),$_POST['num_cni'],$file_name1,$file_name2,trim($_POST['pseudo']),trim($_POST['Mot_de_passe']),"inactif","serveuse",$file_name3)); 
                echo'Enregistrement reussi!';
            }
            
        }
        else
        {
                echo"Entrez une image";
        }


      }


    break;



    

     // lister personnels 

    case'lister_personnel':

        $reponse = $bdd->query('SELECT * FROM users ORDER BY id_user DESC');
                    
        $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                
        $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                
        echo " {$my_array} ";

    break;

// activer compte

    case "activer_compte":
            
        $id_user =$_POST['id_user'];
        $reponse_requete  = $bdd->prepare("UPDATE users SET etat_profil =? WHERE id_user = ?");
        $reponse_requete->execute(array("actif",$id_user)); 
        echo "Compte actif!";
        
    break;


// desactiver compte 

    case "desactiver_compte":
            
        $id_user =$_POST['id_user'];
        $reponse_requete  = $bdd->prepare("UPDATE users SET etat_profil =? WHERE id_user = ?");
        $reponse_requete->execute(array("inactif",$id_user)); 
        echo "Compte desactif!";
        
    break;
    
     
// supprimer compte

    case "supprimer_compte":
            
        $id_user =$_POST['id_user'];
        $reponse_requete  = $bdd->prepare(" DELETE FROM users  WHERE id_user = ?");
        $reponse_requete->execute(array($id_user)); 
        echo "Compte supprimer!";
        
    break;


// connexion 

case "connexion":

    $pseudo     = trim($_POST['pseudo']);
    $mot_passe  = trim($_POST['mot_passe']);

    if(!empty($pseudo) and !empty($mot_passe))
    {
        $reponse_requete  = $bdd->prepare("SELECT * FROM  users WHERE pseudo = ? and mot_passe = ? " );
        $reponse_requete->execute(array($pseudo,$mot_passe));
        $resultat = $reponse_requete->fetch(); 
        

        if($resultat) 
        {
            if($resultat['etat_profil'] == "inactif")
            {
                echo "-compte_error-";
            }
            else
            {
                echo $resultat['pseudo']."-".$resultat['mot_passe'] ."-".$resultat['nom']."-".$resultat['prenom']."-".$resultat['id_user']."-".$resultat['profil']."-".$resultat['num_cni']."-".$resultat['num_tel1'];
               
            }
        }
        else
        {
            echo "-email_error-";
        }

    }
    else 
    {
        echo'-vide-';
    }
        
break;


 case 'historique':

 $requete = $bdd->prepare('SELECT * FROM mes_commandes WHERE id_user = ? ORDER BY id_cmd DESC');		
       
 $requete->execute(array($_POST['id_user']));

 $resultat  = $requete->fetchall(PDO::FETCH_ASSOC);
  
 $my_array = json_encode($resultat,JSON_PRETTY_PRINT);

 echo " {$my_array} ";	

break;

case "modifier_compte":
    //  echo  $_POST['information'];
     
    //  die();


    $information = json_decode($_POST['information'],true);
    $id_user     = $_POST['id_user'];
    //   var_dump($_FILES['avatar']['name']);  
    //   die();
    $reponse_requete  = $bdd->prepare("SELECT  id_user , mot_passe FROM users WHERE id_user = ?");
    $reponse_requete->execute(array($id_user));
    $resultat = $reponse_requete->fetch(); 
        
    if ($resultat['mot_passe'] == $information['_ancien_mot'] )
    {
      

        if(isset($_FILES['avatar']['name']) and !empty($_FILES['avatar']['name'])) 
        {
            $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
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

                    $requete = $bdd->prepare("UPDATE users SET Nom=?, Prenom=?, num_cni=?, mot_passe=?, pseudo=? ,profil=? WHERE id_user=?");
                    $requete->execute(array($information['_nom'],$information['_prenom'],$information['_cni'],$information['_password'],$information['_identifiant'],$file_name,$id_user));
                    echo "modification reussi avec photo";
    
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
            $requete = $bdd->prepare("UPDATE users SET Nom=?, Prenom=?, num_cni=?, mot_passe=?, pseudo=? WHERE id_user=?");
            $requete->execute(array($information['_nom'],$information['_prenom'],$information['_cni'],$information['_password'],$information['_identifiant'],$id_user));
            echo "modification reussi";
            
        } 
        
    }
    else
    {
        
        echo "Ancien mot de passe incorrect";
    }
    
break;

}


?>