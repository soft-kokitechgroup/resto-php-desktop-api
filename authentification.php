<?php

include("db_connexion.php");

 $pseudo = trim($_POST['pseudo']);
 $mot_passe =trim($_POST['mot_passe']);

 if(!empty($pseudo) and !empty($mot_passe))
 {
     $reponse_requete  = $bdd->prepare("SELECT * FROM  users,settings,etablissement WHERE pseudo = ? and mot_passe = ? " );
     $reponse_requete->execute(array($pseudo,$mot_passe));
     $resultat = $reponse_requete->fetch(); 
     

     if($resultat) 
     {
         if($resultat['etat_profil'] == "inactif")
         {
             echo "Votre compte est desactivé!";
         }
         elseif($resultat['type_user'] == "admin" or $resultat['type_user'] == "Caisse" or $resultat['type_user'] == "Directeur" or $resultat['type_user'] == "Economat")
         {
            echo $resultat['pseudo']."-".$resultat['mot_passe'] ."-".$resultat['nom']."-".$resultat['prenom']."-".$resultat['id_user']."-".$resultat['type_user']."-".$resultat['num_cni']."-".$resultat['profil']."-".$resultat['date_debut']."-".$resultat['date_fin']."-".$resultat['telephone']."-".$resultat['nom_ets'];
             // ;
             // ."-".$resultat['cni']."-".$resultat['id']."-".$resultat['image'];
         }else
         {
            echo"Erreur profil!";  
         } 
     }
     else
     {
         echo " login ou mot de passe incorrect!";
     }

 }
 else 
 {
     echo'Veillez remplir tous les champs!';
 }
     

?>