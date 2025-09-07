<?php
    

  header('Content-type:application/json;charset=utf-8');
  
	/*************************************************************************
					declaration des variables
	**************************************************************************/
	$hote = 	'localhost';
	$user = 	'root';
	$password =	'';
    include('db_connexion.php');
	
	
	/************************************************************************
					declaration des fonction
	************************************************************************/
	
	require 'liste_table.php';

 

	/***********************************************************************
					reception des donnees sur POST ou GET
	***********************************************************************/
	

	$choix_table = $_POST['table'];

	$nom 		= (isset($_POST['nom']      ) ? $_POST['nom']       : "" );
	$prenom		= (isset($_POST['prenom']   ) ? $_POST['prenom']    : "" );
	$naissance	= (isset($_POST['naissance']) ? $_POST['naissance'] : "" );
	$num_tel1	= (isset($_POST['num_tel1'] ) ? $_POST['num_tel1']  : "" );
	$num_tel2	= (isset($_POST['num_tel2'] ) ? $_POST['num_tel2']  : "" );
	$email		= (isset($_POST['email']    ) ? $_POST['email']     : "" );
	$num_cni	= (isset($_POST['num_cni']  ) ? $_POST['num_cni']   : "" );
	$pseudo		= (isset($_POST['pseudo']   ) ? $_POST['pseudo']    : "" );
	$mot_passe	= (isset($_POST['mot_passe']) ? $_POST['mot_passe'] : "" );
	
	$pseudo_check = 0;
	$cni_check = 0;

	// var_dump($_FILES['img_cni_avant']['size']); 
	/***********************************************************************
	
	***********************************************************************/



	switch( $choix_table ){



        case 'enregistrement':

	
            if( empty($nom) or empty($prenom) or empty($naissance) or empty($num_tel1) or empty($num_tel2) or empty($email) or empty($num_cni) or empty($pseudo) or empty($mot_passe) ){
    
                    
                echo "veuillez renseigner toutes vos informations dans le formulaire";
    
            }
            else{  
                try{
    
                     $bdd = new PDO('mysql:host=localhost;dbname=db_resto;charset=utf8','root','');
                    include('db_connexion.php');
                    $reponse = $bdd->query('SELECT pseudo,num_cni FROM users');
    
    
                    if( empty($reponse->columnCount) ){
                        
                        $pseudo_check = 1;
                        $cni_check = 1;
                        
                    }
                    else{
                        $pseudo_check = 0;
                        $cni_check = 0;
                    }
    
                    while($resultat = $reponse->fetch() ) { 	
                        
    
                        if($resultat['pseudo'] == $pseudo){
    
                            echo "le pseudonyme {$pseudo} existe deja";
                            $pseudo_check = 0;
                        //	die();		
                        }
                        else{
                            $pseudo_check = 1;
                        }
    
    
                        if($resultat['num_cni'] == $num_cni){
                            
                            echo "le numero de CNI {$num_cni} existe deja";
                            $cni_check = 0;
                            //die();
                        }
                        else{
                            ($cni_check = 1);
                        }
                                
                    }
    
                    
                
    
                    if( $pseudo_check == 1 and $cni_check == 1 ){ // on fait l'enregistrement
    
                        
                        $localdir = getcwd();
                        $upload_dir = "{$localdir}/dreams_photo";
    
    
                        if( $_FILES['img_cni_avant']['error'] == UPLOAD_ERR_OK ){
    
                            $tmp_name = $_FILES['img_cni_avant']['tmp_name'];
    
                            $name = basename( $_FILES['img_cni_avant']['name'] );
    
                            move_uploaded_file($tmp_name, "$upload_dir/$name");
                            rename("$upload_dir/$name", "$upload_dir/{$nom}_{$pseudo}_cni_avant.jpg");
                
    
                        }
    
        
                        if( $_FILES['img_cni_arriere']['error'] == UPLOAD_ERR_OK ){
    
                            $tmp_name = $_FILES['img_cni_arriere']['tmp_name'];
    
                            $name = basename( $_FILES['img_cni_arriere']['name'] );
    
                            move_uploaded_file($tmp_name, "$upload_dir/$name");
                            rename("$upload_dir/$name", "$upload_dir/{$nom}_{$pseudo}_cni_arriere.jpg");
                
    
                        }
    
    
                        $requete = $bdd->prepare('INSERT 
                        INTO users(nom,prenom,naissance,num_tel1,num_tel2,email,num_cni,pseudo,mot_passe,img_cni_avant,img_cni_arriere)
                        VALUES(:nom, :prenom, :naissance, :num_tel1, :num_tel2, :email, :num_cni, :pseudo, :mot_passe, :img_cni_avant, :img_cni_arriere)
                        ');
    
                        try{
    
                            $status = $requete->execute(
                        
                            array(
                                'nom' => $nom,
                                'prenom' => $prenom,
                                'naissance' => $naissance,
                                'num_tel1' => $num_tel1,
                                'num_tel2' => $num_tel2,
                                'email' => $email,
                                'num_cni' => $num_cni,
                                'img_cni_avant' =>  "dreams_photo/{$nom}_{$pseudo}_cni_avant.jpg",
                                'img_cni_arriere' => "dreams_photo/{$nom}_{$pseudo}_cni_arriere.jpg",
                                'pseudo' => $pseudo,
                                'mot_passe' => $mot_passe
                            )
                        );
    
                        }catch(Exception $e){
    
                            echo $e->getMessage();
                        }
    
                        
    
                        if($status == true){
    
                            echo "succes";
                        }
                        else{
                            echo "Erreur lors de l'insertion verifiez vos information";
                        }
    
    
                    }
    
                    $reponse->closeCursor();
                    $pseudo_check = 0;
                    $cni_check = 0;
    
                }
                catch(exception $except){
    
                    echo "une erreur systeme c'est produite ";
                    
    
                }
    
            }
    
        break;

	case "menu" :
            
/*
    lister_table($hote,$user,$password,$database_cocktail,$SELECT_FROM_SANS_ALCOOL);
		echo "_table_";
    lister_table($hote,$user,$password,$database_cocktail,$SELECT_FROM_AVEC_ALCOOL);
		echo "_table_";


		lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_BIERES);
		echo "_table_";
		lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_EAUX_MINERALES);
    echo "_table_";
		lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_BOISSONS_CHAUDES);
    echo "_table_";
		lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_VINS_ROUGES);
		echo "_table_";
		lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_VINS_BLANCS);
		echo "_table_";
		lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_VINS_ROSES);
		echo "_table_";
		lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_DIGESTIFS_COGNAC);
		echo "_table_";

		lister_table($hote,$user,$password,$database_apperitif,$SELECT_FROM_SPIRITUEUX_ET_LIQUEURS);
		echo "_table_";
		lister_table($hote,$user,$password,$database_apperitif,$SELECT_FROM_CHAMPAGNES); */
   
   echo "ok";
   
	break;
	

	case 'biere_import':

	//	 lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_BIERE_IMPORT);


			$bdd = new PDO('mysql:host=localhost;dbname=BOISSONS_LOCALES;charset=utf8','root','');
				
			$reponse = $bdd->query('SELECT * FROM biere_import');
		
      $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
      
      $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
      
      echo " {$my_array} ";		
		       
		
	break;


	case 'biere_locale':

	//	 lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_BIERE_LOCALE);

		
			$bdd = new PDO('mysql:host=localhost;dbname=BOISSONS_LOCALES;charset=utf8','root','');
				
			$reponse = $bdd->query('SELECT * FROM biere_locale');
		
      $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
      
      $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
      
      echo " {$my_array} ";
		
		
	break;


	case 'soft_drink':

	//	 lister_table($hote,$user,$password,$database_boisson_local,$SELECT_FROM_SOFT_DRINK);

			$bdd = new PDO('mysql:host=localhost;dbname=BOISSONS_LOCALES;charset=utf8','root','');
				
			$reponse = $bdd->query('SELECT * FROM BOISSONS_LOCALES.soft_drink');
		
      $resultat  = $reponse->fetchall(PDO::FETCH_ASSOC);
      
      $my_array = json_encode($resultat, JSON_PRETTY_PRINT );
      
      echo " {$my_array} ";	
					
	break;



	

	case 'connection':

		$bdd = new PDO('mysql:host=localhost;dbname=COMPTE;charset=utf8','root','');

		$requete = $bdd->prepare("SELECT mot_passe FROM Enregistrement WHERE pseudo = ? AND etat_profil = 'actif' ");		
	       
		$requete->execute(array($pseudo));
		
		foreach($requete->fetch() as $row){
		
			if($row == $mot_passe){
				
				echo "$row";
				break;
			}
		}

		break;


	case 'my_commande':


		$bdd = new PDO('mysql:host=localhost;dbname=COMPTE;charset=utf8','root','');


		$requete = $bdd->prepare('INSERT INTO mes_commandes(nom,prenom,pseudo,intitule,date,prix,commande) VALUES(:nom, :prenom, :pseudo, :intitule, :date, :prix, :commande)');

		

		$status = $requete->execute(  
		
			array(
				'nom'	     =>  $_POST['nom'],
				'prenom'   =>  $_POST['prenom'],
				'pseudo'   =>  $_POST['pseudo'],
				'intitule' =>  $_POST['intitule'],
				'date'     =>  $_POST['date'],
				'commande' =>  $_POST['commande'],
				'prix'     =>  $_POST['prix']
			)
		
		);



		if($status == true){

			echo "Votre commande a été enregistré à la caisse. \n\r Veuillez recuperer votre ticket de bon de commande à la caisse. ";

		}
		else{

			echo "Une erreur c'est produite lors de l'envoie de votre commande";
		}

	break;



	case 'historique':

		$bdd = new PDO('mysql:host=localhost;dbname=COMPTE;charset=utf8','root','');

		$requete = $bdd->prepare('SELECT intitule,date,etat,prix,commande FROM mes_commandes WHERE pseudo = ?');		
	       
		$requete->execute(array($pseudo));
   
    $resultat  = $requete->fetchall(PDO::FETCH_ASSOC);
      
   $my_array = json_encode($resultat,JSON_PRETTY_PRINT);
    
   //$valeur = json_last_error_msg();
   //$int = utf8_encode(json_last_error());
    echo " {$my_array} ";	
		

	break;
 
 
 
  case "lister_cocktails":
  
        $bdd  = new PDO('mysql:host=localhost;dbname=COCKTAILS;charset=utf8','root','');
  	
             switch( $_POST['cocktail'] ){
             
             
                 case "sans_alcool":
                 
                     $reponse2  = $bdd->query( "SELECT * FROM COCKTAILS.SANS_ALCOOL ORDER BY Nom");
                     $resultat2  = $reponse2->fetchall(PDO::FETCH_ASSOC);
                     
                     $data = json_encode($resultat2, JSON_PRETTY_PRINT );
      		        	 echo " {$data} ";
              
                 break;
                 
                 
                 case "avec_alcool":
                 
                   			$reponse1  = $bdd->query( "SELECT * FROM COCKTAILS.AVEC_ALCOOL ORDER BY Nom");
                        $resultat1  = $reponse1->fetchall(PDO::FETCH_ASSOC);
                 
                       $data = json_encode($resultat1, JSON_PRETTY_PRINT );
      		        	   echo " {$data} ";
                                     
                 break;
             
           
          }
        	

  
  break;



  case "lister_apperitif":
  
        $bdd  = new PDO('mysql:host=localhost;charset=utf8','root','');
  	
             switch( $_POST['apperitif'] ){
             
             
                 case "spiritueux":
                 
                     $reponse2  = $bdd->query( "SELECT * FROM APPERITIFS.SPIRITUEUX_ET_LIQUEURS ORDER BY Nom");
                     $resultat2  = $reponse2->fetchall(PDO::FETCH_ASSOC);
                     
                     $data = json_encode($resultat2, JSON_PRETTY_PRINT );
      		        	 echo " {$data} ";
              
                 break;
                 
                 
                 case "champagne":
                 
                   			$reponse1  = $bdd->query( "SELECT * FROM APPERITIFS.CHAMPAGNES ORDER BY Nom");
                        $resultat1  = $reponse1->fetchall(PDO::FETCH_ASSOC);
                 
                       $data = json_encode($resultat1, JSON_PRETTY_PRINT );
      		        	   echo " {$data} ";
                                     
                 break;
             
           
          }
        	

  
  break;
  
  
  
  case "lister_boisson_locale":
  
  
  		  $bdd = new PDO('mysql:host=localhost;dbname=BOISSONS_LOCALES;charset=utf8','root','');
  				
         
        $reponse1  = $bdd->query("SELECT * FROM BOISSONS_LOCALES.BIERES_ET_SOFTS_DRINKS ORDER BY Nom");
        $reponse3  = $bdd->query("SELECT * FROM BOISSONS_LOCALES.BOISSONS_CHAUDES ORDER BY Nom");
        $reponse4  = $bdd->query("SELECT * FROM BOISSONS_LOCALES.DIGESTIFS_COGNAC ORDER BY Nom");
        $reponse5  = $bdd->query("SELECT * FROM BOISSONS_LOCALES.EAUX_MINERALES ORDER BY Nom");
        $reponse7  = $bdd->query("SELECT * FROM BOISSONS_LOCALES.VINS_ROUGES ORDER BY Nom");
        $reponse8  = $bdd->query("SELECT * FROM BOISSONS_LOCALES.VINS_ROSES ORDER BY Nom");
        $reponse9  = $bdd->query("SELECT * FROM BOISSONS_LOCALES.VINS_BLANCS ORDER BY Nom");
        
        
        $resultat1  = $reponse1->fetchall(PDO::FETCH_ASSOC);
        $resultat3  = $reponse3->fetchall(PDO::FETCH_ASSOC);
        $resultat4  = $reponse4->fetchall(PDO::FETCH_ASSOC);
        $resultat5  = $reponse5->fetchall(PDO::FETCH_ASSOC);
        $resultat7  = $reponse7->fetchall(PDO::FETCH_ASSOC);
        $resultat8  = $reponse8->fetchall(PDO::FETCH_ASSOC);
        $resultat9  = $reponse9->fetchall(PDO::FETCH_ASSOC);
        
        $my_array = array();
        
        $my_array['biere_soft_drink']   = $resultat1 ;
        $my_array['boisson_chaude']     = $resultat3 ;
        $my_array['digestif']           = $resultat4 ;
        $my_array['eaux_minerale']      = $resultat5 ;
        $my_array['vin_rouge']          = $resultat7 ;
        $my_array['vin_rose']           = $resultat8 ;
        $my_array['vin_blanc']          = $resultat9 ;
        
           
        $data = json_encode($my_array);
        
  			echo " {$data} ";	
  
  
  
  
  break;
  



	default:

	//	echo "default";
	break;

	}
?>
