<?php require_once _DIR_ . '/../views/partials/header.php'; ?>

<div class="container mt-4">
    <h1>Ajouter un livre</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="index.php?action=add" method="post">
        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" class="form-control" id="titre" name="titre" required>
        </div>
        
        <div class="form-group">
            <label for="auteur">Auteur *</label>
            <input type="text" class="form-control" id="auteur" name="auteur" required>
        </div>
        
        <div class="form-group">
            <label for="nbPages">Nombre de pages *</label>
            <input type="number" class="form-control" id="nbPages" name="nbPages" min="1" required>
        </div>
        
        <div class="form-group">
            <label for="edition">Édition</label>
            <input type="text" class="form-control" id="edition" name="edition">
        </div>
        
        <div class="form-group">
            <label for="datePub">Date de publication</label>
            <input type="date" class="form-control" id="datePub" name="datePub">
        </div>
        
        <button type="submit" class="btn btn-primary">Ajouter</button>
        <a href="index.php?action=index" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php require_once _DIR_ . '/../views/partials/footer.php'; ?>
