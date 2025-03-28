<?php require_once _DIR_ . '/../views/partials/header.php'; ?>

<div class="container mt-4">
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php
            switch ($_GET['success']) {
                case 'added': echo 'Livre ajouté avec succès'; break;
                case 'updated': echo 'Livre mis à jour avec succès'; break;
                case 'deleted': echo 'Livre supprimé avec succès'; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?php
            switch ($_GET['error']) {
                case 'not_found': echo 'Livre non trouvé'; break;
                case 'delete_failed': echo 'Échec de la suppression'; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <h1 class="mb-4">Liste des livres</h1>
    <a href="index.php?action=addForm" class="btn btn-primary mb-3">Ajouter un livre</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Pages</th>
                <th>Édition</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($livres as $livre): ?>
            <tr>
                <td><?= htmlspecialchars($livre['titre']) ?></td>
                <td><?= htmlspecialchars($livre['auteur']) ?></td>
                <td><?= $livre['nbPages'] ?></td>
                <td><?= htmlspecialchars($livre['edition']) ?></td>
                <td><?= date('d/m/Y', strtotime($livre['datePub'])) ?></td>
                <td>
                    <a href="index.php?action=details&id=<?= $livre['id'] ?>" class="btn btn-info btn-sm">Voir</a>
                    <a href="index.php?action=editForm&id=<?= $livre['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="index.php?action=delete&id=<?= $livre['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once _DIR_ . '/../views/partials/footer.php'; ?>
