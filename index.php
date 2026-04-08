<?php
session_start();
if(isset($_POST['login'])) {
    if($_POST['code'] == "2024") { $_SESSION['auth'] = true; header("Location: dashboard.php"); }
    else { $err = "Accès refusé : Code incorrect."; }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sénégal État-Civil | Connexion</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%); height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-box { background: rgba(255, 255, 255, 0.95); padding: 40px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); width: 350px; text-align: center; }
        h2 { color: #1a73e8; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 1px; }
        input { width: 100%; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 10px; font-size: 18px; text-align: center; outline: none; }
        button { width: 100%; padding: 15px; background: #1a73e8; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #1557b0; }
        .err { color: #d93025; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>REPUBLIQUE DU SENEGAL</h2>
        <p>Officier d'État-Civil</p>
        <form method="POST">
            <input type="password" name="code" placeholder="CODE AGENT" autofocus required>
            <?php if(isset($err)) echo "<div class='err'>$err</div>"; ?>
            <button type="submit" name="login">SE CONNECTER</button>
        </form>
    </div>
</body>
</html>