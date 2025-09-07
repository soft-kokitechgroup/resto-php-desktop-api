<?php

include('db_connexion.php');

$pseudo=$_POST['pseudo'];
$mot_passe=$_POST['mot_passe'];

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
            echo $resultat['pseudo']."-".$resultat['mot_passe'];
            // ."-".$resultat['nom']."-".$resultat['prenom'];
            // ;
            // ."-".$resultat['cni']."-".$resultat['id']."-".$resultat['image'];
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
    

?>