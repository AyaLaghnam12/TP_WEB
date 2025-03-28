<?php
require_once _DIR_ . '/../BDD/connexion.php';

class Livre {
    private $id;
    private $titre;
    private $auteur;
    private $nbPages;
    private $edition;
    private $datePub;
    
   
    public function getId() { return $this->id; }
    public function getTitre() { return $this->titre; }
    public function getAuteur() { return $this->auteur; }
    public function getNbPages() { return $this->nbPages; }
    public function getEdition() { return $this->edition; }
    public function getDatePub() { return $this->datePub; }
    
    public function setTitre($titre) { $this->titre = $titre; }
    public function setAuteur($auteur) { $this->auteur = $auteur; }
    public function setNbPages($nbPages) { $this->nbPages = $nbPages; }
    public function setEdition($edition) { $this->edition = $edition; }
    public function setDatePub($datePub) { $this->datePub = $datePub; }
    
    
    public static function getAllLivres() {
        $db = Database::connect();
        $query = $db->query('SELECT * FROM livres ORDER BY titre');
        $livres = $query->fetchAll();
        Database::disconnect();
        return $livres;
    }
    
    public static function getLivreById($id) {
        $db = Database::connect();
        $query = $db->prepare('SELECT * FROM livres WHERE id = ?');
        $query->execute([$id]);
        $livre = $query->fetch();
        Database::disconnect();
        return $livre;
    }
    
    public static function addLivre($data) {
        $db = Database::connect();
        $query = $db->prepare('INSERT INTO livres (titre, auteur, nbPages, edition, datePub) VALUES (?, ?, ?, ?, ?)');
        $success = $query->execute([
            $data['titre'],
            $data['auteur'],
            $data['nbPages'],
            $data['edition'],
            $data['datePub']
        ]);
        Database::disconnect();
        return $success;
    }
    
    public static function editLivreById($id, $data) {
        $db = Database::connect();
        $query = $db->prepare('UPDATE livres SET titre = ?, auteur = ?, nbPages = ?, edition = ?, datePub = ? WHERE id = ?');
        $success = $query->execute([
            $data['titre'],
            $data['auteur'],
            $data['nbPages'],
            $data['edition'],
            $data['datePub'],
            $id
        ]);
        Database::disconnect();
        return $success;
    }
    
    public static function deleteLivreById($id) {
        $db = Database::connect();
        $query = $db->prepare('DELETE FROM livres WHERE id = ?');
        $success = $query->execute([$id]);
        Database::disconnect();
        return $success;
    }
}
?>
