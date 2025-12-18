<?php
// Configuration de la connexion à la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jeu_combat');

// Constantes du jeu
define('DEGATS_PAR_COUP', 5);
define('DEGATS_MAX', 100);

// Établir la connexion
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die('<div style="background: #f8d7da; color: #721c24; padding: 20px; margin: 20px; border-radius: 5px;">
        <h3>Erreur de connexion à la base de données</h3>
        <p><strong>Message :</strong> ' . htmlspecialchars($e->getMessage()) . '</p>
        <p><strong>Solution :</strong> Vérifiez que :</p>
        <ol>
            <li>MySQL est démarré dans XAMPP/WAMP</li>
            <li>La base de données "jeu_combat" existe</li>
            <li>Exécutez le fichier db.sql dans phpMyAdmin</li>
        </ol>
        </div>');
}
?>