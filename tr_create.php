<?php
include "connexion.php";

if (isset($_POST['submit'])) {

    // Récupération et sécurisation des données du formulaire
    $nomMarche   = mysqli_real_escape_string($connexion, trim($_POST['nomMarche']));
    $description = mysqli_real_escape_string($connexion, trim($_POST['description']));
    $capacite    = (int) $_POST['capacite'];
    $adresse     = mysqli_real_escape_string($connexion, trim($_POST['adresse']));
    $telephone   = mysqli_real_escape_string($connexion, trim($_POST['telephone']));
    $idVille     = (int) $_POST['idVille'];

    // Initialisation du chemin de l'image
    $chemin = "";

    // Vérifier que le fichier existe avant d'y accéder
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image_marche  = $_FILES['image']['name'];
        $extention     = explode(".", $image_marche);
        $vraiExtension = strtolower(end($extention));
        $tablrExt      = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($vraiExtension, $tablrExt)) {
            $nomFichier     = date("Y-m-d") . "_" . date("H-i-s");
            $vrainomFichier = $nomFichier . "." . $vraiExtension;
            $chemin         = "images/" . $vrainomFichier;
            $fichierTemp    = $_FILES['image']['tmp_name'];
            move_uploaded_file($fichierTemp, $chemin);
        }
    }

    // Vérification que les champs obligatoires ne sont pas vides
    if (!empty($nomMarche) && !empty($description) && $capacite > 0) {

        // Insertion dans la table marche
        $requete = "INSERT INTO marche (nomMarche, description, capacite, adresse, telephone, image, id_Ville)
                    VALUES ('$nomMarche', '$description', '$capacite', '$adresse', '$telephone', '$chemin', '$idVille')";
        $execution = mysqli_query($connexion, $requete);

        if ($execution) {
            // Redirection avec message de succès
            header("location: index.php?success=1");
        } else {
            header("location: create.php?error=1");
        }
    } else {
        header("location: create.php?error=1");
    }

} else {
    header("location: create.php");
}
?>