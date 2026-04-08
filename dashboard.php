<?php
session_start();
if(!isset($_SESSION['auth'])) { header("Location: index.php"); exit(); }

// Logique de déconnexion
if(isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); }

// Logique d'enregistrement
$msg = "";
if(isset($_POST['save'])) {
    $data = strtoupper($_POST['nom'])."|".$_POST['pre']."|".$_POST['sex']."|".$_POST['dat']."|".$_POST['lie']."|".$_POST['per']."|".$_POST['mer']."|".$_POST['tel']."\n";
    file_put_contents("registre.txt", $data, FILE_APPEND);
    $msg = "Acte enregistré avec succès.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | État-Civil</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; height: 100vh; }
        /* Sidebar */
        .sidebar { width: 260px; background: #2c3e50; color: white; display: flex; flex-direction: column; }
        .sidebar h2 { padding: 20px; font-size: 18px; border-bottom: 1px solid #34495e; margin: 0; }
        .sidebar a { padding: 15px 20px; color: #bdc3c7; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover, .active { background: #34495e; color: white; border-left: 4px solid #1a73e8; }
        /* Main Content */
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { color: #2c3e50; margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full { grid-column: span 2; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        input, select { width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 8px; box-sizing: border-box; }
        .btn-act { background: #1a73e8; color: white; border: none; padding: 15px 25px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .msg-pop { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="registre.php">📜 Grand Registre</a>
        <h2>MAIRIE SACRÉ-CŒUR</h2>
        <a href="dashboard.php" class="active">📝 Nouvelle Déclaration</a>
        <a href="demande.php">🔍 Recherche & Extraits</a>
        <a href="?logout" style="margin-top: auto; color: #e74c3c;">🚪 Déconnexion</a>
    </div>

    <div class="content">
        <div class="card">
            <h1>Enregistrement d'un nouvel acte</h1>
            <?php if($msg) echo "<div class='msg-pop'>$msg</div>"; ?>
            <form method="POST">
                <div class="form-grid">
                    <div><label>NOM DE L'ENFANT</label><input type="text" name="nom" required></div>
                    <div><label>PRÉNOM</label><input type="text" name="pre" required></div>
                    <div><label>SEXE</label><select name="sex"><option>MASCULIN</option><option>FEMININ</option></select></div>
                    <div><label>DATE DE NAISSANCE</label><input type="date" name="dat" required></div>
                    <div class="full"><label>LIEU DE NAISSANCE</label><input type="text" name="lie" required></div>
                    <div><label>PRÉNOM & NOM DU PÈRE</label><input type="text" name="per" required></div>
                    <div><label>PRÉNOM & NOM DE LA MÈRE</label><input type="text" name="mer" required></div>
                    <div class="full"><label>TÉLÉPHONE PARENT (WHATSAPP)</label><input type="text" name="tel" placeholder="77XXXXXXX" required></div>
                </div>
                <br>
                <button type="submit" name="save" class="btn-act">SAUVEGARDER DANS LE REGISTRE</button>
            </form>
        </div>
    </div>
</body>
</html>