<?php
include('db_connexion.php');
       


      $pseudo  = $_POST['pseudo'];
      $num_cni = $_POST['num_cni'];
      
      $searchidentifiant = $bdd->prepare('SELECT pseudo FROM users where pseudo = ?');
      $searchidentifiant->execute(array($pseudo));
      $result_searchidentifiant = $searchidentifiant->fetch();

      $search_cni = $bdd->prepare("SELECT * FROM users WHERE num_cni = ?");
      $search_cni->execute(array($num_cni));
      $result_search_cni= $search_cni->fetch();

      if($result_searchidentifiant)
      {
        echo("Ce nom d'utilisateur existe déja!");
      }
      elseif($result_search_cni)
      {
        echo("Ce numero de CNI existe déja");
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
                $status = $reponse_requete->execute(array(NULL,trim($_POST['nom']),trim($_POST['prenom']),$_POST['naissance'],$_POST['num_tel1'],$_POST['num_tel2'],trim($_POST['email']),$_POST['num_cni'],$file_name1,$file_name2,trim($pseudo),trim($_POST['Mot_de_passe']),"inactif","serveuse",$file_name3)); 
                echo'Enregistrement reussi!';
            }
            
        }
        else
        {
                echo"Entrez une image";
        }


      }

?>