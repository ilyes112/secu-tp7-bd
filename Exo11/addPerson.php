<?php
    
       
      $nom = $_POST['valNom'];
      $prenom = $_POST['valPrenom'];
      $points = $_POST['valPoints'];
      
      //===========================
       $host = "localhost";
       $dbname = "db_persons";
       $username = "root";
       $password = "";
       //create a pdo object 
        $pdo = new PDO(
          "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
           $username,
           $password
        );
        //==========================


        $sql = "INSERT INTO person(nom, prenom, points) VALUES(?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $points]);
        
          echo "person ajoute !";


?>