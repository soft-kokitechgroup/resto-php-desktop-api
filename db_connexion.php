<?php
    try{
        
         $bdd = new PDO('mysql:host=localhost;dbname=db_resto','kgssoft','Kgsrdwm@2023');
        // $bdd = new PDO('mysql:host=kokitechgroup.cm;dbname=kokite867_resto','kokite867_rest','Ts4?RYM?7xm1');

    } catch(PDOException $e){

        print "Erreur de connexion!" . $e->getMessage() . "</br>";
        die();
        
    }

?>