<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="updatePerson.php">
             
            <label for="valid" >id : </label>
            <input type="Text" , name="valid", id="form_id">
            <br>
            <label for="valNom" >Nom : </label>
            <input type="Text" , name="valNom", id="form_nom">
             <br>
            <label for="valPrenom" >prenom : </label>
            <input type="Text" , name="valPrenom", id="form_prenom">
            <br> 
            <label for="valpoints" >points : </label>
            <input type="Text" , name="valPoints", id="form_points">
            <br>
            <button value="submit">Edit </button>
            
    </form>
</body>
</html>