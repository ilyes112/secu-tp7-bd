<?php
      $id = $_POST['valid'];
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
        $sql = "DELETE FROM person WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo "PERSON deleted ! "

?>