<?php
session_start();
if(!isset($_SESSION['auth'])) { header("Location: index.php"); exit(); }

$toutes_les_declarations = [];
if(file_exists("registre.txt")) {
    $toutes_les_declarations = file("registre.txt");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Grand Registre | Mairie</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f4f7f6; height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; display: flex; flex-direction: column; height: 100vh; position: fixed; }
        .sidebar h2 { padding: 20px; font-size: 18px; border-bottom: 1px solid #34495e; margin: 0; text-align: center; }
        .sidebar a { padding: 15px 20px; color: #bdc3c7; text-decoration: none; border-left: 4px solid transparent; }
        .sidebar a:hover, .active { background: #34495e; color: white; border-left: 4px solid #1a73e8; }
        
        .content { flex: 1; margin-left: 260px; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; color: #2c3e50; text-align: left; padding: 15px; border-bottom: 2px solid #1a73e8; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; color: #555; font-size: 14px; }
        tr:hover { background: #f1f3f4; }
        
        .badge-h { background: #e8f0fe; color: #1a73e8; padding: 4px 10px; border-radius: 12px; font-weight: bold; font-size: 11px; }
        .badge-f { background: #fce4ec; color: #d81b60; padding: 4px 10px; border-radius: 12px; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>MAIRIE SACRÉ-CŒUR</h2>
        <a href="dashboard.php">📝 Nouvelle Déclaration</a>
        <a href="demande.php">🔍 Recherche & Extraits</a>
        <a href="registre.php" class="active">📜 Grand Registre</a>
        <a href="dashboard.php?logout" style="margin-top: auto; color: #e74c3c;">🚪 Déconnexion</a>
    </div>

    <div class="content">
        <div class="card">
            <h1 style="color: #2c3e50; margin-top:0;">📜 Registre des Naissances</h1>
            <p style="color: #666;">Liste complète de tous les actes enregistrés dans la commune.</p>

            <table>
                <thead>
                    <tr>
                        <th>NOM & PRÉNOM</th>
                        <th>SEXE</th>
                        <th>DATE & LIEU</th>
                        <th>PARENTS</th>
                        <th>CONTACT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($toutes_les_declarations)): ?>
                        <tr><td colspan="5" style="text-align:center; padding:30px;">Aucune déclaration dans le registre.</td></tr>
                    <?php else: ?>
                        <?php foreach($toutes_les_declarations as $ligne): 
                            $d = explode("|", trim($ligne)); ?>
                            <tr>
                                <td><strong><?php echo $d[0] . " " . $d[1]; ?></strong></td>
                                <td>
                                    <span class="<?php echo ($d[2] == 'MASCULIN') ? 'badge-h' : 'badge-f'; ?>">
                                        <?php echo $d[2]; ?>
                                    </span>
                                </td>
                                <td>Le <?php echo $d[3]; ?><br><small>à <?php echo $d[4]; ?></small></td>
                                <td><?php echo $d[5]; ?> & <?php echo $d[6]; ?></td>
                                <td><a href="https://wa.me/221<?php echo $d[7]; ?>" target="_blank" style="text-decoration:none;">📲 <?php echo $d[7]; ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>