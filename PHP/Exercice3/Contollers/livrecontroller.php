<?php
require_once _DIR_ . '/../models/Livre.php';

class LivreController {
    
    public function index() {
        $livres = Livre::getAllLivres();
        require _DIR_ . '/../views/index.php';
    }
    
   
    public function details($id) {
        $livre = Livre::getLivreById($id);
        if (!$livre) {
            header('Location: index.php?action=index&error=not_found');
            exit();
        }
        require _DIR_ . '/../views/details.php';
    }
    
    public function addForm() {
        require _DIR_ . '/../views/add.php';
    }
    
    
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $errors = [];
            if (empty($_POST['titre'])) $errors[] = 'Le titre est requis';
            if (empty($_POST['auteur'])) $errors[] = 'L\'auteur est requis';
            if (!is_numeric($_POST['nbPages']) || $_POST['nbPages'] <= 0) $errors[] = 'Le nombre de pages doit être un nombre positif';
            
            if (empty($errors)) {
                $data = [
                    'titre' => htmlspecialchars($_POST['titre']),
                    'auteur' => htmlspecialchars($_POST['auteur']),
                    'nbPages' => intval($_POST['nbPages']),
                    'edition' => htmlspecialchars($_POST['edition']),
                    'datePub' => $_POST['datePub']
                ];
                
                if (Livre::addLivre($data)) {
                    header('Location: index.php?action=index&success=added');
                    exit();
                } else {
                    $errors[] = 'Erreur lors de l\'ajout du livre';
                }
            }
            
            
            require _DIR_ . '/../views/add.php';
        } else {
            header('Location: index.php?action=addForm');
            exit();
        }
    }
    
   
    public function editForm($id) {
        $livre = Livre::getLivreById($id);
        if (!$livre) {
            header('Location: index.php?action=index&error=not_found');
            exit();
        }
        require _DIR_ . '/../views/edit.php';
    }
    
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $errors = [];
            if (empty($_POST['titre'])) $errors[] = 'Le titre est requis';
            if (empty($_POST['auteur'])) $errors[] = 'L\'auteur est requis';
            if (!is_numeric($_POST['nbPages']) || $_POST['nbPages'] <= 0) $errors[] = 'Le nombre de pages doit être un nombre positif';
            
            if (empty($errors)) {
                $data = [
                    'titre' => htmlspecialchars($_POST['titre']),
                    'auteur' => htmlspecialchars($_POST['auteur']),
                    'nbPages' => intval($_POST['nbPages']),
                    'edition' => htmlspecialchars($_POST['edition']),
                    'datePub' => $_POST['datePub']
                ];
                
                if (Livre::editLivreById($id, $data)) {
                    header('Location: index.php?action=details&id=' . $id . '&success=updated');
                    exit();
                } else {
                    $errors[] = 'Erreur lors de la modification du livre';
                }
            }
            
            
            $livre = Livre::getLivreById($id);
            require _DIR_ . '/../views/edit.php';
        } else {
            header('Location: index.php?action=editForm&id=' . $id);
            exit();
        }
    }
    
   
    public function delete($id) {
        if (Livre::deleteLivreById($id)) {
            header('Location: index.php?action=index&success=deleted');
            exit();
        } else {
            header('Location: index.php?action=details&id=' . $id . '&error=delete_failed');
            exit();
        }
    }
}
?>
