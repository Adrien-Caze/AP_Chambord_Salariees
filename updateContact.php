<?php

    $id = $_GET['id'];
    $nom = $_GET['name'];
    $prenom = $_GET['surname'];
	  $naissance = $_GET['date_naissance'];
	  $embauche = $_GET['date_embauche'];
    $salaire = $_GET['salaire'];
    $service = $_GET['service'];

	  $servername = 'localhost';
      $username = 'sio';
      $password = 'sio';
      $dbname = "chambord";
            
     //On essaie de se connecter
      try{
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
          //On définit le mode d'erreur de PDO sur Exception
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          //echo 'Connexion réussie';
      }
            
    /*On capture les exceptions si une exception est lancée et on affiche
    *les informations relatives à celle-ci*/
    catch(PDOException $e){
         echo "Erreur : " . $e->getMessage();
    }

    try { 
      /*Sélectionne toutes les valeurs dans la table contact*/
      $sql = "update salaries set nom='$nom', prenom='$prenom',date_naissance='$naissance',date_embauche='$embauche',salaire= '$salaire',service= '$service' where id=$id";
      $conn->exec($sql);
     header('Location: listeSalaries.php');
    }
                  
   catch(PDOException $e){
         echo "Erreur : " . $e->getMessage();
     }
  ?>