<?php

include('db_connexion.php');  

$choix = $_POST['table'];

switch($choix)
{

case'password_forget':

    $mon_numero_cni= $_POST['ma_cni'];
    // $reponse_resultat  = $bdd->query("SELECT * FROM  tab_utilisateur WHERE cni=".$mon_numero_cni);
    $reponse_resultat  = $bdd->prepare("SELECT * FROM  users WHERE num_cni= ?");
    $reponse_resultat->execute(array($mon_numero_cni));
    $resultat = $reponse_resultat->fetch(PDO::FETCH_ASSOC); 
     echo $resultat['pseudo']." - ".$resultat['mot_passe'];
  break;

case'modifier_profil':
     
    $id_pro   = $_POST['id_pro'];
    $nom      = $_POST['nom'];
    $prenom   = $_POST['prenom'];
    $pseudo   = $_POST['pseudo'];
    $num1     = $_POST['num_tel1'];
    $password = $_POST['password'];
    $cni      = $_POST['num_cni'];

    

    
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
                $reponse_requete  = $bdd->prepare("UPDATE users SET nom =?,prenom =?,num_cni =?,pseudo= ?,mot_passe = ?, profil=? WHERE id_user =?");
                $status = $reponse_requete->execute(array($nom,$prenom,$cni,$pseudo,$password,$file_name,$id_pro)); 
                echo "Modification reussie!";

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
        $reponse_requete  = $bdd->prepare("UPDATE users SET nom =?,prenom =?,num_cni =?,pseudo= ?,mot_passe = ? WHERE id_user =?");
        $status = $reponse_requete->execute(array($nom,$prenom,$cni,$pseudo,$password,$id_pro)); 
        echo "Modification reussie sans image!";
        
    }
    
break;






}

?>