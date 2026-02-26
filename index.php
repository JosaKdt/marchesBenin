<?php
include "connexion.php";

// Récupérer tous les marchés avec le nom de la ville (jointure)
$requete = "SELECT m.id_Marche, m.nomMarche, m.description, m.capacite,
            m.adresse, m.telephone, m.image, v.nomVille
            FROM marche m
            LEFT JOIN ville v ON m.id_Ville = v.id_Ville
            ORDER BY m.nomMarche ASC";
$execution = mysqli_query($connexion, $requete);

if (!$execution) {
    die("Erreur SQL : " . mysqli_error($connexion));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marchés du Bénin - Liste des Marchés</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-success fw-bold">Liste des Marchés du Bénin</h4>

        <!-- Alerte de succès pour ajout -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Marché ajouté avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Alerte de succès pour suppression -->
        <?php if (isset($_GET['delete'])): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                Marché supprimé avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Affichage en cartes, 3 par ligne -->
        <div class="row">
            <?php while ($marche = mysqli_fetch_assoc($execution)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">

                        <?php
                        $imagePath = $marche['image'];
                        if (!empty($imagePath) && file_exists($imagePath)) {
                            echo '<img src="' . $imagePath . '" class="card-img-top" alt="Image Marché" style="height:200px; object-fit:cover;">';
                        } else {
                            echo '<img src="https://via.placeholder.com/400x200?text=Aucune+image" class="card-img-top" alt="Aucune image" style="height:200px; object-fit:cover;">';
                        }
                        ?>

                        <div class="card-body">
                            <h5 class="card-title fw-bold text-success">
                                <?php echo htmlspecialchars($marche['nomMarche']); ?>
                            </h5>
                            <p class="card-text text-muted">
                                <?php echo htmlspecialchars($marche['description']); ?>
                            </p>
                            <p class="card-text">
                                <strong>Capacité :</strong> <?php echo $marche['capacite']; ?> places
                            </p>
                            <p class="card-text">
                                <strong>Adresse :</strong> <?php echo htmlspecialchars($marche['adresse']); ?>
                            </p>
                            <p class="card-text">
                                <strong>Téléphone :</strong> <?php echo htmlspecialchars($marche['telephone']); ?>
                            </p>
                            <p class="card-text">
                                <strong>Ville :</strong> <?php echo htmlspecialchars($marche['nomVille']); ?>
                            </p>
                        </div>

                        <div class="card-footer d-flex justify-content-end">
                            <a class="btn btn-danger btn-sm"
                               onclick="return confirm('Etes-vous sûr de vouloir supprimer ce marché ?')"
                               href="supprimer_marche.php?id=<?php echo $marche['id_Marche']; ?>">
                                Supprimer
                            </a>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>