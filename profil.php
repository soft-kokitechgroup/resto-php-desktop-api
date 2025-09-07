<?php
 include('db_connexion.php');

 $choix = $_POST['table'];

 switch($choix)
 {
 
 case'ajouter_profil':
 
    $pseudo = trim($_POST['pseudo']);
    $reponse = json_decode($_POST['data']);
      
    $searchidentifiant = $bdd->prepare('SELECT pseudo FROM users where pseudo = ?');
    $searchidentifiant->execute(array($pseudo));
    $result_searchidentifiant = $searchidentifiant->fetch();

    $search_cni = $bdd->prepare("SELECT * FROM users WHERE num_cni = ?");
    $search_cni->execute(array(trim($reponse->cni)));
    $result_search_cni= $search_cni->fetch();

    if($result_searchidentifiant)
    {
      echo'cet identifiant existe déja veiller utiliser un autre identifiant';
    }
    elseif($result_search_cni)
    {
      echo("Ce numero de CNI existe déja");
    }
    else
    {

    $compt = 0;
    if(!empty($_FILES['cni']['name']) and !empty($_FILES['avatar']['name'])) 
    {
        $extensionsValides = array('jpg', 'jpeg', 'gif', 'png','jfif');
        $extensionUpload = strtolower(substr(strrchr($_FILES['cni']['name'], '.'), 1));
        $length = 3;
        $namefile1 = bin2hex(random_bytes($length));
        if(in_array($extensionUpload, $extensionsValides)) 
        {
            $chemin = "photo/".$namefile1.".".$extensionUpload;
            $resultat = move_uploaded_file($_FILES['cni']['tmp_name'], $chemin);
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
            $status = $reponse_requete->execute(array(NULL,trim($reponse->nom),trim($reponse->prenom),$reponse->date_nais,trim($reponse->telephone1),trim($reponse->telephone2),trim($reponse->email),trim($reponse->cni),$file_name1,"",$pseudo,trim($reponse->password),"inactif",trim($reponse->poste),$file_name3)); 
            echo'Enregistrement reussi!';
        }
        
    }
    else
    {
            echo"Entrez une image";
    }


    }
    
 break;
 
}   

?>