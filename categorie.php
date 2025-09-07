<?php

include('db_connexion.php');

$choix = $_POST['table'];

switch($choix)
{

case'ajouter_categorie':

    $search_categorie = $bdd->prepare("SELECT nom_cat FROM categories WHERE nom_cat = ?");
    $search_categorie->execute(array($_POST['Nom_categorie']));
    $result_search_categorie = $search_categorie->fetch();

    if($result_search_categorie)
    {
        echo'La catégorie existe déjà!'; 
    }
    else
    {
        $reponse_requete  = $bdd->prepare("INSERT INTO categories VALUES (?,?,?)");
        $reponse_requete->execute(array(NULL,trim($_POST['Nom_categorie']),trim($_POST['Descriptif']))); 
        echo'Catégorie Ajoutée avec success!'; 
    }

   
break;


// lister categories

case'lister_categories':

    $reponse = $bdd->query('SELECT * FROM categories  ORDER BY id_cat DESC');
                        
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
    echo " {$my_array} ";

break;



case'lister_produits':

    $reponse = $bdd->query('SELECT * FROM produits,categories WHERE produits.id_cat = categories.id_cat ORDER BY id_prod DESC');
                        
    $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                    
    $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                    
    echo " {$my_array} ";

break;



case'modifier_categorie':


    $search_categorie= $bdd->prepare("SELECT * FROM categories WHERE nom_cat = ?");
    $search_categorie->execute(array(trim($_POST['Nom_categorie'])));
    $result_search_categorie = $search_categorie->fetch();

    if($result_search_categorie)
    {
        echo('La catégorie existe déja!');
    }
    else
    {
        $reponse_resultat  = $bdd->prepare("UPDATE categories SET nom_cat = ?, descriptif_cat=? WHERE id_cat = ?");
        $reponse_resultat->execute(array($_POST['Nom_categorie'],$_POST['Descriptif'],$_POST['id'] ));
        echo("Modification Réussie!");
    }


break;



}

    

?>