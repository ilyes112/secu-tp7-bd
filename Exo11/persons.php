<?php
   $host = "localhost";
   $dbname = "db_persons";
   $username = "root";
   $password = "";

   try{
      $pdo = new PDO(
          "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
           $username,
           $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM person";
        $stmt = $pdo->query($sql);
 
   }catch(PDOException $e){
           die("Connection error: ". $e->getMessage());
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <?php
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            echo "<tr>";
             echo "<td>" . htmlspecialchars($row['id']) . "</td>";
             echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
             echo "<td>" . htmlspecialchars($row['prenom']) . "</td>";
            echo "<tr>";

        }
        
        ?>

    </table>
</body>
</html>


