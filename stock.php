<?php


include('db_connexion.php');

$choix = $_POST['table'];

switch($choix)
{

    case'add_stock':

        $datetime = date("Y-m-d H:i:s");
    
        $search_product = $bdd->prepare("SELECT * FROM produits WHERE nom_prod = ?");
        $search_product->execute(array(trim($_POST['nom_produit'])));
        $result_search_product = $search_product->fetch();
    
        if($result_search_product)  
    
        {
              $new_quantite = intval($result_search_product['quantite_prod']) + intval($_POST['quantite_produit']);
    
              $insert_entre_stock = $bdd->prepare("INSERT INTO entre_stock VALUES (?,?,?,?,?)");
              $insert_entre_stock->execute(array(NULL,$result_search_product['id_prod'],$_POST['id_user'],$_POST['quantite_produit'],$datetime));
    
              $update_qte = $bdd->prepare("UPDATE produits SET quantite_prod = ? WHERE id_prod = ?");
              $update_qte->execute(array($new_quantite,$result_search_product['id_prod']));
              echo('Opération Effectuée!');
            
        }
    
        else 
    
        {
            echo("Ce produit n'existe pas!");
    
        }

    break;



    case'historique_entre_stock':

        
            $reponse = $bdd->query('SELECT * FROM entre_stock,produits,categories,users WHERE entre_stock.id_prod = produits.id_prod and entre_stock.id_user = users.id_user and produits.id_cat = categories.id_cat ORDER BY id_entre DESC');
                                
            $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
                            
            $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
                            
            echo " {$my_array} ";
     break;
}




      
         

    

?>