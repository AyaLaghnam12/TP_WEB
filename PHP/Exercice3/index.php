<?php
require_once _DIR_ . '/BDD/connexion.php';
require_once _DIR_ . '/controllers/LivreController.php';


$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;


$controller = new LivreController();


switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'details':
        $controller->details($id);
        break;
    case 'addForm':
        $controller->addForm();
        break;
    case 'add':
        $controller->add();
        break;
    case 'editForm':
        $controller->editForm($id);
        break;
    case 'edit':
        $controller->edit($id);
        break;
    case 'delete':
        $controller->delete($id);
        break;
    default:
        header('HTTP/1.0 404 Not Found');
        echo 'Page non trouvée';
        break;
}
?>
