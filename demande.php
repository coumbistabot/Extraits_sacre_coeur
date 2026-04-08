<?php
session_start();
if(!isset($_SESSION['auth'])) { header("Location: index.php"); exit(); }
$res = [];
$search_done = false;

if(isset($_POST['find'])) {
    $search_done = true;
    $s = strtoupper(trim($_POST['s']));
    if(file_exists("registre.txt")) {
        foreach(file("registre.txt") as $l) {
            $d = explode("|", trim($l));
            // Recherche si le NOM (d[0]) ou le PRENOM (d[1]) correspond
            if(strpos($d[0], $s) !== false || strpos(strtoupper($d[1]), $s) !== false) {
                $res[] = $d;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Consultation | État-Civil</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; display: flex; background: #f4f7f6; height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; display: flex; flex-direction: column; height: 100vh; position: fixed; }
        .sidebar h2 { padding: 20px; font-size: 18px; border-bottom: 1px solid #34495e; margin: 0; text-align: center; }
        .sidebar a { padding: 15px 20px; color: #bdc3c7; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .active { background: #34495e; color: white; border-left: 4px solid #1a73e8; }
        
        .content { flex: 1; margin-left: 260px; padding: 40px; }
        .search-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .search-bar { display: flex; gap: 10px; }
        .search-bar input { flex: 1; padding: 15px; border-radius: 8px; border: 1px solid #ddd; font-size: 16px; }
        .btn-search { background: #1a73e8; color: white; border: none; padding: 0 30px; border-radius: 8px; cursor: pointer; font-weight: bold; }

        /* Style de l'Extrait Trouvé */
        .acte-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); margin-bottom: 25px; border-top: 5px solid #1a73e8; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .acte-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .sexe-badge { padding: 5px 15px; background: #e8f0fe; color: #1a73e8; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
        .info-item { font-size: 15px; color: #555; }
        .info-item strong { color: #2c3e50; }

        .btns-action { display: flex; gap: 15px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
        .btn-wa { background: #25d366; color: white; padding: 12px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-wa:hover { background: #1ebd59; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3); }
        .btn-pdf { background: #e74c3c; color: white; padding: 12px 20px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-pdf:hover { background: #c0392b; }

        .no-result { text-align: center; color: #999; padding: 40px; }

        @media print { .sidebar, .search-container, .btns-action, .no-print { display: none !important; } .content { margin-left: 0; padding: 0; } .acte-card { box-shadow: none; border: 1px solid #ddd; } }
    </style>
</head>
<body>
    <div class="sidebar no-print">
        <a href="registre.php">📜 Grand Registre</a>
        <h2>MAIRIE SACRÉ-CŒUR</h2>
        <a href="dashboard.php">📝 Nouvelle Déclaration</a>
        <a href="demande.php" class="active">🔍 Recherche & Extraits</a>
        <a href="dashboard.php?logout" style="margin-top: auto; color: #e74c3c;">🚪 Déconnexion</a>
    </div>

    <div class="content">
        <div class="search-container no-print">
            <h1 style="margin-top:0; font-size: 22px; color: #2c3e50;">Rechercher un acte</h1>
            <form method="POST" class="search-bar">
                <input type="text" name="s" placeholder="Entrez le NOM DE FAMILLE pour voir les boutons..." required value="<?php echo isset($_POST['s']) ? $_POST['s'] : ''; ?>">
                <button type="submit" name="find" class="btn-search">CHERCHER</button>
            </form>
        </div>

        <?php if($search_done && empty($res)): ?>
            <div class="no-result card">❌ Aucun acte trouvé pour ce nom.</div>
        <?php endif; ?>

        <?php foreach($res as $r): 
            $message_whatsapp = "Bonjour, l'acte de naissance de " . $r[1] . " " . $r[0] . " est prêt à la mairie.";
        ?>
            <div class="acte-card">
                <div class="acte-header">
                    <div>
                        <h2 style="margin:0; color:#1a73e8; text-transform: uppercase;"><?php echo $r[1] . " " . $r[0]; ?></h2>
                        <small style="color:#888;">EXTRAIT DE REGISTRE D'ÉTAT-CIVIL</small>
                    </div>
                    <span class="sexe-badge"><?php echo $r[2]; ?></span>
                </div>

                <div class="info-grid">
                    <div class="info-item">Né(e) le : <strong><?php echo $r[3]; ?></strong></div>
                    <div class="info-item">Lieu : <strong><?php echo $r[4]; ?></strong></div>
                    <div class="info-item">Père : <strong><?php echo $r[5]; ?></strong></div>
                    <div class="info-item">Mère : <strong><?php echo $r[6]; ?></strong></div>
                </div>

                <div class="btns-action no-print">
                    <a href="https://wa.me/221<?php echo trim($r[7]); ?>?text=<?php echo urlencode($message_whatsapp); ?>" target="_blank" class="btn-wa">
                        📲 ENVOYER WHATSAPP
                    </a>
                    <button onclick="window.print()" class="btn-pdf">
                        📄 IMPRIMER PDF
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>