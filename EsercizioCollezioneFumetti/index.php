<?php
// index.php - Pagina principale con login e registrazione
session_start();
require_once 'config.php';

// Se già loggato, vai alla dashboard
if (isset($_SESSION['utente_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errore = '';
$successo = '';
$modalita = 'login'; // login o registrazione

// Gestione REGISTRAZIONE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['azione']) && $_POST['azione'] === 'registra') {
    $modalita = 'registrazione';
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $errore = 'Tutti i campi sono obbligatori.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Email non valida.';
    } elseif (strlen($password) < 6) {
        $errore = 'La password deve avere almeno 6 caratteri.';
    } else {
        $pdo = connetti_db();
        // Controlla se username o email già esistono
        $stmt = $pdo->prepare("SELECT id FROM utenti WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $errore = 'Username o email già in uso.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utenti (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $successo = 'Registrazione completata! Ora puoi fare il login.';
            $modalita = 'login';
        }
    }
}

// Gestione LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['azione']) && $_POST['azione'] === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $errore = 'Inserisci username e password.';
    } else {
        $pdo = connetti_db();
        $stmt = $pdo->prepare("SELECT id, username, password FROM utenti WHERE username = ?");
        $stmt->execute([$username]);
        $utente = $stmt->fetch();

        if ($utente && password_verify($password, $utente['password'])) {
            $_SESSION['utente_id'] = $utente['id'];
            $_SESSION['username']  = $utente['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $errore = 'Username o password errati.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collezione Fumetti - Accesso</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="pagina-login">

    <div class="logo-area">
        <div class="logo-icona">&#9733;</div>
        <h1>Collezione Fumetti</h1>
        <p>Gestisci la tua collezione personale</p>
    </div>

    <!-- Toggle tra login e registrazione -->
    <div class="tab-switcher">
        <button class="tab-btn <?php echo $modalita === 'login' ? 'attivo' : ''; ?>" onclick="mostraForm('login')">
            Login
        </button>
        <button class="tab-btn <?php echo $modalita === 'registrazione' ? 'attivo' : ''; ?>" onclick="mostraForm('registrazione')">
            Registrati
        </button>
    </div>

    <?php if ($errore): ?>
        <div class="messaggio errore"><?php echo htmlspecialchars($errore); ?></div>
    <?php endif; ?>
    <?php if ($successo): ?>
        <div class="messaggio successo"><?php echo htmlspecialchars($successo); ?></div>
    <?php endif; ?>

    <!-- Form Login -->
    <div id="form-login" class="form-box" style="display: <?php echo $modalita === 'login' ? 'block' : 'none'; ?>">
        <form method="POST" action="index.php" onsubmit="return validaLogin()">
            <input type="hidden" name="azione" value="login">

            <div class="campo">
                <label for="login-username">Username</label>
                <input type="text" id="login-username" name="username" placeholder="Il tuo username">
            </div>

            <div class="campo">
                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password" placeholder="La tua password">
            </div>

            <button type="submit" class="btn-principale">Entra</button>
        </form>
    </div>

    <!-- Form Registrazione -->
    <div id="form-registrazione" class="form-box" style="display: <?php echo $modalita === 'registrazione' ? 'block' : 'none'; ?>">
        <form method="POST" action="index.php" onsubmit="return validaRegistrazione()">
            <input type="hidden" name="azione" value="registra">

            <div class="campo">
                <label for="reg-username">Username</label>
                <input type="text" id="reg-username" name="username" placeholder="Scegli un username">
            </div>

            <div class="campo">
                <label for="reg-email">Email</label>
                <input type="email" id="reg-email" name="email" placeholder="La tua email">
            </div>

            <div class="campo">
                <label for="reg-password">Password</label>
                <input type="password" id="reg-password" name="password" placeholder="Almeno 6 caratteri">
            </div>

            <button type="submit" class="btn-principale">Registrati</button>
        </form>
    </div>

</div>

<script src="script.js"></script>
</body>
</html>
