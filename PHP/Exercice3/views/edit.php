<?php require_once _DIR_ . '/../views/partials/header.php'; ?>

<div class="container mt-4">
    <h1>Modifier le livre</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="index.php?action=edit&id=<?= $livre['id'] ?>" method="post">
        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="auteur">Auteur *</label>
            <input type="text" class="form-control" id="auteur" name="auteur" value="<?= htmlspecialchars($livre['auteur']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="nbPages">Nombre de pages *</label>
            <input type="number" class="form-control" id="nbPages" name="nbPages" min="1" value="<?= $livre['nbPages'] ?>" required>
        </div>
        
        <div class="form-group">
            <label for="edition">Édition</label>
            <input type="text" class="form-control" id="edition" name="edition" value="<?= htmlspecialchars($livre['edition']) ?>">
        </div>
        
        <div class="form-group">
            <label for="datePub">Date de publication</label>
            <input type="date" class="form-control" id="datePub" name="datePub" value="<?= $livre['datePub'] ?>">
        </div>
        
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="index.php?action=details&id=<?= $livre['id'] ?>" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php require_once _DIR_ . '/../views/partials/footer.php'; ?>
