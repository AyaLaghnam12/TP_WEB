<?php require_once _DIR_ . '/../views/partials/header.php'; ?>

<div class="container mt-4">
    <?php if (isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
        <div class="alert alert-success">Livre mis à jour avec succès</div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?php
            switch ($_GET['error']) {
                case 'delete_failed': echo 'Échec de la suppression'; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <h1><?= htmlspecialchars($livre['titre']) ?></h1>
    
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Auteur:</strong> <?= htmlspecialchars($livre['auteur']) ?></p>
            <p><strong>Nombre de pages:</strong> <?= $livre['nbPages'] ?></p>
            <p><strong>Édition:</strong> <?= htmlspecialchars($livre['edition']) ?></p>
            <p><strong>Date de publication:</strong> <?= date('d/m/Y', strtotime($livre['datePub'])) ?></p>
        </div>
    </div>
    
    <div class="mb-3">
        <a href="index.php?action=editForm&id=<?= $livre['id'] ?>" class="btn btn-warning">Modifier</a>
        <a href="index.php?action=delete&id=<?= $livre['id'] ?>" class="btn btn-danger" onclick="
