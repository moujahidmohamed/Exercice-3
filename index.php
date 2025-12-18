<?php
require_once 'config.php';

// Récupérer tous les guerriers
try {
    $sql = "SELECT * FROM guerrier ORDER BY degats ASC, nom ASC";
    $stmt = $pdo->query($sql);
    $guerriers = $stmt->fetchAll();
    $nombre_guerriers = count($guerriers);
} catch (PDOException $e) {
    die('<div class="error">Erreur : ' . htmlspecialchars($e->getMessage()) . '</div>');
}

// Message d'action
$message = '';
if (isset($_GET['message'])) {
    switch ($_GET['message']) {
        case 'creer_success':
            $message = '<div class="success">✅ Guerrier créé avec succès !</div>';
            break;
        case 'creer_error':
            $message = '<div class="error">❌ Erreur : ce nom est déjà utilisé ou invalide !</div>';
            break;
        case 'frapper_success':
            $message = '<div class="success">⚔️ Coup porté avec succès !</div>';
            break;
        case 'mort':
            $message = '<div class="error">💀 Le guerrier est mort et a été retiré du jeu !</div>';
            break;
        default:
            $message = '<div class="error">⚠️ Action inconnue</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu de combat - Guerriers</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        header {
            background: linear-gradient(to right, #141e30, #243b55);
            color: white;
            padding: 30px;
            text-align: center;
            border-bottom: 5px solid #c31432;
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        header p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-top: 10px;
        }
        
        .card {
            padding: 30px;
            margin: 25px;
            border-radius: 10px;
            background: #f8f9fa;
            border-left: 5px solid #007bff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .card h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ddd;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 1.1rem;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 14px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus {
            border-color: #4A00E0;
            outline: none;
            box-shadow: 0 0 0 3px rgba(74, 0, 224, 0.1);
        }
        
        button {
            padding: 14px 28px;
            background: linear-gradient(to right, #28a745, #20c997);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        th {
            background: linear-gradient(to right, #4A00E0, #8E2DE2);
            color: white;
            padding: 16px;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        td {
            border: 1px solid #ddd;
            padding: 16px;
            text-align: center;
            vertical-align: middle;
        }
        
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        tr:hover {
            background: #e9ecef;
            transform: scale(1.01);
            transition: all 0.2s;
        }
        
        .barre-degats {
            height: 24px;
            background: #e9ecef;
            border-radius: 12px;
            overflow: hidden;
            margin: 8px 0;
            position: relative;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .degats-remplissage {
            height: 100%;
            background: linear-gradient(to right, #28a745, #ffc107, #dc3545);
            transition: width 0.5s ease-in-out;
            position: relative;
        }
        
        .pourcentage-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: bold;
            color: #333;
            text-shadow: 1px 1px 1px white;
            z-index: 1;
        }
        
        .btn-frapper {
            background: linear-gradient(to right, #dc3545, #c82333);
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn-frapper:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(12, 33, 172, 0.3);
        }
        
        .success {
            background: linear-gradient(to right, #d4edda, #c3e6cb);
            color: #155724;
            padding: 20px;
            border-radius: 8px;
            margin: 20px;
            border-left: 5px solid #ce2791ff;
            animation: fadeIn 0.5s;
        }
        
        .error {
            background: linear-gradient(to right, #f8d7da, #f5c6cb);
            color: #721c24;
            padding: 20px;
            border-radius: 8px;
            margin: 20px;
            border-left: 5px solid #dc3545;
            animation: fadeIn 0.5s;
        }
        
        .mort {
            background: linear-gradient(to right, #f8d7da, #f5c6cb) !important;
            opacity: 0.7;
        }
        
        .statut {
            font-weight: bold;
            font-size: 1.1rem;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .statut-sain {
            background: #d4edda;
            color: #155724;
        }
        
        .statut-blesse {
            background: #fff3cd;
            color: #856404;
        }
        
        .statut-critique {
            background: #f8d7da;
            color: #721c24;
        }
        
        .statut-mort {
            background: #6c757d;
            color: white;
        }
        
        .regles {
            padding: 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            margin: 25px;
        }
        
        .regles h3 {
            margin-bottom: 15px;
            color: white;
        }
        
        .regles p {
            margin-bottom: 10px;
            padding-left: 20px;
            position: relative;
        }
        
        .regles p:before {
            content: "•";
            position: absolute;
            left: 0;
            font-size: 1.5rem;
        }
        
        .compteur {
            background: #4A00E0;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            .container {
                border-radius: 0;
                margin: 0;
            }
            
            header {
                padding: 20px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .card {
                margin: 15px;
                padding: 20px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            th, td {
                padding: 10px;
                font-size: 14px;
            }
            
            .btn-frapper {
                padding: 8px 16px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>⚔️ JEU DE COMBAT</h1>
            <p>Créez vos guerriers et combattez jusqu'à la mort !</p>
        </header>
        
        <?php echo $message; ?>
        
        <div class="card">
            <h2>🏹 Créer un nouveau guerrier</h2>
            <form action="creer.php" method="post">
                <div class="form-group">
                    <label for="nom">Nom du guerrier :</label>
                    <input type="text" id="nom" name="nom" required 
                           placeholder="Entrez un nom unique (max 50 caractères)"
                           maxlength="50">
                </div>
                <button type="submit">✨ Créer le guerrier</button>
            </form>
        </div>
        
        <div class="card">
            <h2>📊 Liste des guerriers <span class="compteur"><?php echo $nombre_guerriers; ?></span></h2>
            
            <?php if ($nombre_guerriers === 0): ?>
                <div style="text-align: center; padding: 40px; color: #6c757d;">
                    <h3>📭 Aucun guerrier disponible</h3>
                    <p>Créez votre premier guerrier pour commencer le combat !</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Dégâts</th>
                            <th>Barre de vie</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($guerriers as $guerrier): 
                            $pourcentage = ($guerrier['degats'] / DEGATS_MAX) * 100;
                            $est_mort = $guerrier['degats'] >= DEGATS_MAX;
                            
                            // Déterminer la classe de statut
                            if ($est_mort) {
                                $statut_class = 'statut-mort';
                                $statut_text = '💀 MORT';
                            } elseif ($guerrier['degats'] >= 70) {
                                $statut_class = 'statut-critique';
                                $statut_text = '⚠️ CRITIQUE';
                            } elseif ($guerrier['degats'] >= 30) {
                                $statut_class = 'statut-blesse';
                                $statut_text = '😓 BLESSÉ';
                            } else {
                                $statut_class = 'statut-sain';
                                $statut_text = '😊 EN FORME';
                            }
                        ?>
                            <tr class="<?php echo $est_mort ? 'mort' : ''; ?>">
                                <td><strong>#<?php echo $guerrier['id']; ?></strong></td>
                                <td><strong style="font-size: 1.2rem;"><?php echo htmlspecialchars($guerrier['nom']); ?></strong></td>
                                <td>
                                    <span style="font-weight: bold; font-size: 1.1rem;">
                                        <?php echo $guerrier['degats']; ?> / <?php echo DEGATS_MAX; ?>
                                    </span>
                                </td>
                                <td style="width: 250px;">
                                    <div class="barre-degats">
                                        <div class="degats-remplissage" 
                                             style="width: <?php echo $pourcentage; ?>%"></div>
                                        <span class="pourcentage-text"><?php echo round(100 - $pourcentage); ?>% PV</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="statut <?php echo $statut_class; ?>">
                                        <?php echo $statut_text; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!$est_mort): ?>
                                        <a href="frapper.php?id=<?php echo $guerrier['id']; ?>" 
                                           class="btn-frapper" 
                                           onclick="return confirm('Frapper <?php echo htmlspecialchars($guerrier['nom']); ?> ? (-<?php echo DEGATS_PAR_COUP; ?>PV)')">
                                            ⚔️ Frapper (-<?php echo DEGATS_PAR_COUP; ?>PV)
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #999; font-style: italic;">Déjà mort</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="regles">
            <h3>📜 Règles du jeu :</h3>
            <p>Chaque coup inflige <strong><?php echo DEGATS_PAR_COUP; ?> points de dégâts</strong></p>
            <p>Un guerrier meurt à <strong><?php echo DEGATS_MAX; ?> points de dégâts</strong></p>
            <p>Les guerriers morts sont <strong>automatiquement supprimés</strong></p>
            <p>Les noms doivent être <strong>uniques</strong> (pas de doublons)</p>
        </div>
        
    
    <script>
        // Animation pour les barres de vie
        document.addEventListener('DOMContentLoaded', function() {
            const barres = document.querySelectorAll('.degats-remplissage');
            barres.forEach(barre => {
                const width = barre.style.width;
                barre.style.width = '0%';
                setTimeout(() => {
                    barre.style.width = width;
                }, 100);
            });
            
            // Confirmation pour frapper
            const liensFrapper = document.querySelectorAll('.btn-frapper');
            liensFrapper.forEach(lien => {
                lien.addEventListener('click', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir frapper ce guerrier ?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>