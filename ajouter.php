<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="form-container">
        <h1>Ajouter un Nouveau Livre</h1>
        <form action="" method="post" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="isbnLivre">ISBN Livre :</label>
                <input type="text" name="isbnLivre" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="titre">Titre :</label>
                <input type="text" name="titre" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="nomAuteur">Nom de l'Auteur :</label>
                <input type="text" name="nomAuteur" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="nbPages">Nombre des pages :</label>
                <input type="number" name="nbPages" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="prix">Prix :</label>
                <input type="number" name="prix" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="image">Cover :</label>
                <input type="file" name="image" class="file-control" required>
            </div>
            
            <button type="submit" class="btn-submit" style="background-color: #2ecc71;">Ajouter le Livre</button>
            <a href="index.php" class="btn-cancel">Annuler</a>
        </form>
    </div>

</body>
</html>

<?php
if(!empty($_POST["isbnLivre"]) && !empty($_POST["titre"]) && !empty($_POST["nomAuteur"]) && !empty($_POST["nbPages"]) && !empty($_POST["prix"]) && !empty($_FILES["image"]["name"])){
    require_once "database.php" ; 
    if(!$db->valideImage($_FILES["image"])){
            header("Location:erreur.php?msg=Probléme d'image") ;
    }else{
       $imageName =  $db->ajouterImage($_FILES["image"]) ;
       $db->insert($_POST["isbnLivre"] , $_POST["titre"] , $_POST["nomAuteur"] , $_POST["nbPages"] , $_POST["prix"] , $imageName ) ;
       header("location:index.php") ; 
    }
}
?>