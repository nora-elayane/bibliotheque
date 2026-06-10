<?php
if(isset($_GET['id'])){
    require_once "database.php" ;
    echo '<link rel="stylesheet" href="style.css">';
    $tab = $db->rechercher($_GET['id']) ;
   echo '<div class="form-container"><h1>Modifier</h1>
        <form action="" method="post" enctype="multipart/form-data">' ;
echo '<div class="form-group"><label for="isbnLivre">ISBN Livre :</label><input type="text" name="isbnLivre" value="' . $tab['isbn_livre'] . '" readonly class="form-control readonly-input"></div>';
    echo '<div class="form-group"><label for="titre">Titre :</label><input type="text" name="titre" value="' . $tab['titre_livre'] . '" class="form-control"></div>';
    echo '<div class="form-group"><label for="nomAuteur">Nom de l\'Auteur :</label><input type="text" name="nomAuteur" value="' . $tab['nomcomplet_auteur'] . '" class="form-control"></div>';
    echo '<div class="form-group"><label for="nbPages">Nombre des pages :</label><input type="number" name="nbPages" value="' . $tab['nb_pages'] . '" class="form-control"></div>';
    echo '<div class="form-group"><label for="prix">Prix :</label><input type="number" name="prix" value="' . $tab['prix'] . '" class="form-control"></div>';
    echo '<div class="form-group"><label for="image">Cover :</label>
          <input type="file" name="image" class="file-control"></div>';
    echo '<button type="submit" class="btn-submit">Enregistrer les modifications</button>
          <a href="index.php" class="btn-cancel">Annuler</a>
          </form></div>' ;

}

if(!empty($_POST["isbnLivre"]) && !empty($_POST["titre"]) && !empty($_POST["nomAuteur"]) && !empty($_POST["nbPages"]) && !empty($_POST["prix"]) && !empty($_FILES["image"]["name"])){
    if(!$db->valideImage($_FILES["image"])){
            header("Location:erreur.php?msg=Probléme d'image") ;
    }else{
       $imageName =  $db->ajouterImage($_FILES["image"]) ;
       $db->update($_POST["titre"] , $_POST["nomAuteur"] , $_POST["nbPages"] , $_POST["prix"] , $imageName , $_POST["isbnLivre"]) ;
       header("location:index.php") ; 
    }
}


?>

