<?php
class Database {
    private static $dbHost = 'localhost';
    private static $dbName = 'crud_livres';
    private static $dbUser = 'root';
    private static $dbPass = '';
    
    private static $connection = null;
    
    public static function connect() {
        if (self::$connection === null) {
            try {
                self::$connection = new PDO(
                    'mysql:host=' . self::$dbHost . ';dbname=' . self::$dbName,
                    self::$dbUser,
                    self::$dbPass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (PDOException $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }
        return self::$connection;
    }
    
    public static function disconnect() {
        self::$connection = null;
    }
}
?>
