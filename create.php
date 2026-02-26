<?php
include "connexion.php";

// Récupérer les villes pour la liste déroulante
$req_villes = "SELECT id_Ville, nomVille FROM ville ORDER BY nomVille ASC";
$res_villes = mysqli_query($connexion, $req_villes);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marchés du Bénin - Ajouter un Marché</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-success fw-bold">Ajouter un nouveau Marché</h4>

        <!-- Alerte de succès -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Marché ajouté avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Alerte d'erreur -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                Une erreur est survenue. Veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout -->
        <form action="tr_create.php" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label fw-bold">Nom du marché *</label>
                <input type="text" class="form-control" name="nomMarche"
                       placeholder="Nom du marché" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description *</label>
                <textarea class="form-control" name="description"
                          rows="3" placeholder="Nom du groupe" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Capacité du marché *</label>
                <input type="number" class="form-control" name="capacite"
                       placeholder="Capacité du marché" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Adresse</label>
                <input type="text" class="form-control" name="adresse"
                       placeholder="Adresse">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Téléphone</label>
                <input type="text" class="form-control" name="telephone"
                       placeholder="Téléphone">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Ville</label>
                <select class="form-select" name="idVille">
                    <option value="">-- Choisir une ville --</option>
                    <?php while ($ville = mysqli_fetch_assoc($res_villes)): ?>
                        <option value="<?php echo $ville['id_Ville']; ?>">
                            <?php echo htmlspecialchars($ville['nomVille']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Image</label>
                <input type="file" class="form-control" name="image">
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-success" name="submit">
                    Enregistrer
                </button>
            </div>

        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>