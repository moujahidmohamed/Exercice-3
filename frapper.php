<?php
require_once 'config.php';

// Récupérer l'ID du guerrier à frapper
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php?message=error');
    exit();
}

try {
    // Récupérer le guerrier
    $sql = "SELECT * FROM guerrier WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $guerrier = $stmt->fetch();
    
    if (!$guerrier) {
        header('Location: index.php?message=error');
        exit();
    }
    
    // Vérifier si le guerrier est déjà mort
    if ($guerrier['degats'] >= DEGATS_MAX) {
        // Supprimer le guerrier mort
        $sql = "DELETE FROM guerrier WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        header('Location: index.php?message=mort');
        exit();
    }
    
    // Ajouter les dégâts
    $nouveaux_degats = $guerrier['degats'] + DEGATS_PAR_COUP;
    
    // Vérifier si le guerrier meurt
    if ($nouveaux_degats >= DEGATS_MAX) {
        // Supprimer le guerrier
        $sql = "DELETE FROM guerrier WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        header('Location: index.php?message=mort');
        exit();
    } else {
        // Mettre à jour les dégâts
        $sql = "UPDATE guerrier SET degats = :degats WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':degats' => $nouveaux_degats,
            ':id' => $id
        ]);
        
        header('Location: index.php?message=frapper_success');
        exit();
    }
    
} catch (PDOException $e) {
    error_log('Erreur frapper.php: ' . $e->getMessage());
    header('Location: index.php?message=error');
    exit();
}
?>