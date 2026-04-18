<?php
// dashboard.php - Pagina principale dopo il login
session_start();
require_once 'config.php';

// Se non loggato, torna al login
if (!isset($_SESSION['utente_id'])) {
    header('Location: index.php');
    exit;
}

$utente_id = $_SESSION['utente_id'];
$username  = $_SESSION['username'];
$errore    = '';
$successo  = '';

$pdo = connetti_db();

// Gestione INSERIMENTO fumetto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['azione']) && $_POST['azione'] === 'aggiungi') {
    $titolo = trim($_POST['titolo'] ?? '');
    $autore = trim($_POST['autore'] ?? '');
    $numero = intval($_POST['numero'] ?? 0);
    $anno   = intval($_POST['anno'] ?? 0);

    $anno_corrente = (int)date('Y');

    if (empty($titolo) || empty($autore) || $numero <= 0 || $anno <= 0) {
        $errore = 'Tutti i campi sono obbligatori e devono essere validi.';
    } elseif ($anno < 1900 || $anno > $anno_corrente) {
        $errore = "L'anno deve essere tra 1900 e $anno_corrente.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO fumetti (utente_id, titolo, autore, numero, anno) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$utente_id, $titolo, $autore, $numero, $anno]);
        $successo = 'Fumetto aggiunto alla collezione!';
    }
}

// Gestione ELIMINAZIONE fumetto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['azione']) && $_POST['azione'] === 'elimina') {
    $fumetto_id = intval($_POST['fumetto_id'] ?? 0);
    if ($fumetto_id > 0) {
        $stmt = $pdo->prepare("DELETE FROM fumetti WHERE id = ? AND utente_id = ?");
        $stmt->execute([$fumetto_id, $utente_id]);
        $successo = 'Fumetto eliminato.';
    }
}

// Recupera tutti i fumetti dell'utente
$stmt = $pdo->prepare("SELECT * FROM fumetti WHERE utente_id = ? ORDER BY data_inserimento DESC");
$stmt->execute([$utente_id]);
$fumetti = $stmt->fetchAll();

$totale = count($fumetti);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Collezione Fumetti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="pagina-dashboard">

<!-- Header -->
<header class="header">
    <div class="header-interno">
        <div class="header-sinistra">        
            <span class="header-titolo">Collezione Fumetti</span>
        </div>
        <div class="header-destra">
            <span class="benvenuto">Ciao, <strong><?php echo htmlspecialchars($username); ?></strong>!</span>
            <a href="logout.php" class="btn-logout">Esci</a>
            <button id="btn-theme" class="btn-theme" onclick="toggleTema()" title="Cambia tema">🌙</button>
        </div>

    </div>    
</header>

<!-- Contenuto principale -->
<main class="contenuto-principale">

    <?php if ($errore): ?>
        <div class="messaggio errore"><?php echo htmlspecialchars($errore); ?></div>
    <?php endif; ?>
    <?php if ($successo): ?>
        <div class="messaggio successo"><?php echo htmlspecialchars($successo); ?></div>
    <?php endif; ?>

    <!-- Sezione aggiungi fumetto -->
    <div class="sezione">
        <div class="sezione-header" onclick="toggleSezione('form-aggiungi')">
            <h2>&#43; Aggiungi un fumetto</h2>
            <span class="freccia" id="freccia-form-aggiungi">&#9660;</span>
        </div>

        <div id="form-aggiungi" class="sezione-corpo">
            <form method="POST" action="dashboard.php" onsubmit="return validaFumetto()">
                <input type="hidden" name="azione" value="aggiungi">

                <div class="griglia-form">
                    <div class="campo">
                        <label for="titolo">Titolo *</label>
                        <input type="text" id="titolo" name="titolo" placeholder="Es: Dylan Dog">
                    </div>

                    <div class="campo">
                        <label for="autore">Autore *</label>
                        <input type="text" id="autore" name="autore" placeholder="Es: Tiziano Sclavi">
                    </div>

                    <div class="campo">
                        <label for="numero">Numero *</label>
                        <input type="number" id="numero" name="numero" placeholder="Es: 1" min="1">
                    </div>

                    <div class="campo">
                        <label for="anno">Anno *</label>
                        <input type="number" id="anno" name="anno" placeholder="Es: 1986" min="1900" max="<?php echo date('Y'); ?>">
                    </div>
                </div>

                <button type="submit" class="btn-principale">Aggiungi alla collezione</button>
            </form>
        </div>
    </div>

    <!-- Sezione lista fumetti -->
    <div class="sezione">
        <div class="sezione-header" onclick="toggleSezione('lista-fumetti')">
            <h2>&#128218; La mia collezione</h2>
            <span class="freccia" id="freccia-lista-fumetti">&#9660;</span>
        </div>

        <div id="lista-fumetti" class="sezione-corpo">
            <?php if ($totale === 0): ?>
                <p class="messaggio-vuoto">Non hai ancora aggiunto nessun fumetto. Inizia aggiungendone uno!</p>
            <?php else: ?>
                <!-- Vista tabella per desktop -->
                <div class="tabella-wrapper">
                    <table class="tabella-fumetti">
                        <thead>
                            <tr>
                                <th>Titolo</th>
                                <th>Autore</th>
                                <th>N°</th>
                                <th>Anno</th>
                                <th>Azione</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fumetti as $f): ?>
                            <tr>
                                <td data-label="Titolo"><strong><?php echo htmlspecialchars($f['titolo']); ?></strong></td>
                                <td data-label="Autore"><?php echo htmlspecialchars($f['autore']); ?></td>
                                <td data-label="N°">#<?php echo htmlspecialchars($f['numero']); ?></td>
                                <td data-label="Anno"><?php echo htmlspecialchars($f['anno']); ?></td>
                                <td data-label="Azione">
                                    <form method="POST" action="dashboard.php" onsubmit="return confermaElimina()">
                                        <input type="hidden" name="azione" value="elimina">
                                        <input type="hidden" name="fumetto_id" value="<?php echo $f['id']; ?>">
                                        <button type="submit" class="btn-elimina">Elimina</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</main>

<script src="script.js"></script>
</body>
</html>
