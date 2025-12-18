<?php
require_once 'config.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    
    // Validation
    if (empty($nom) || strlen($nom) > 50) {
        header('Location: index.php?message=creer_error');
        exit();
    }
    
    try {
        // Vérifier si le nom existe déjà
        $sql = "SELECT COUNT(*) FROM guerrier WHERE nom = :nom";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nom' => $nom]);
        
        if ($stmt->fetchColumn() > 0) {
            header('Location: index.php?message=creer_error');
            exit();
        }
        
        // Créer le nouveau guerrier
        $sql = "INSERT INTO guerrier (nom, degats) VALUES (:nom, 0)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nom' => $nom]);
        
        header('Location: index.php?message=creer_success');
        exit();
        
    } catch (PDOException $e) {
        header('Location: index.php?message=creer_error');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>