// script.js - Validazioni form e toggle visivi

// ===========================
// TOGGLE TRA LOGIN E REGISTRAZIONE
// ===========================
function mostraForm(quale) {
    var formLogin = document.getElementById('form-login');
    var formReg   = document.getElementById('form-registrazione');
    var btnLogin  = document.querySelectorAll('.tab-btn')[0];
    var btnReg    = document.querySelectorAll('.tab-btn')[1];

    if (quale === 'login') {
        formLogin.style.display = 'block';
        formReg.style.display   = 'none';
        btnLogin.classList.add('attivo');
        btnReg.classList.remove('attivo');
    } else {
        formLogin.style.display = 'none';
        formReg.style.display   = 'block';
        btnLogin.classList.remove('attivo');
        btnReg.classList.add('attivo');
    }
}

// ===========================
// TOGGLE SEZIONI DASHBOARD (apri/chiudi)
// ===========================
function toggleSezione(idSezione) {
    var sezione = document.getElementById(idSezione);
    var freccia = document.getElementById('freccia-' + idSezione);

    if (sezione.style.display === 'none') {
        sezione.style.display = 'block';
        if (freccia) freccia.classList.remove('ruotata');
    } else {
        sezione.style.display = 'none';
        if (freccia) freccia.classList.add('ruotata');
    }
}

// ===========================
// VALIDAZIONE FORM LOGIN
// ===========================
function validaLogin() {
    var username = document.getElementById('login-username').value.trim();
    var password = document.getElementById('login-password').value;

    if (username === '') {
        alert('Inserisci il tuo username!');
        return false;
    }

    if (password === '') {
        alert('Inserisci la tua password!');
        return false;
    }

    return true;
}

// ===========================
// VALIDAZIONE FORM REGISTRAZIONE
// ===========================
function validaRegistrazione() {
    var username = document.getElementById('reg-username').value.trim();
    var email    = document.getElementById('reg-email').value.trim();
    var password = document.getElementById('reg-password').value;

    if (username === '') {
        alert('Inserisci uno username!');
        return false;
    }

    if (username.length < 3) {
        alert('Lo username deve avere almeno 3 caratteri!');
        return false;
    }

    if (email === '') {
        alert('Inserisci la tua email!');
        return false;
    }

    // Controllo formato email semplice
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Inserisci un indirizzo email valido!');
        return false;
    }

    if (password === '') {
        alert('Inserisci una password!');
        return false;
    }

    if (password.length < 6) {
        alert('La password deve avere almeno 6 caratteri!');
        return false;
    }

    return true;
}

// ===========================
// VALIDAZIONE FORM AGGIUNGI FUMETTO
// ===========================
function validaFumetto() {
    var titolo = document.getElementById('titolo').value.trim();
    var autore = document.getElementById('autore').value.trim();
    var numero = document.getElementById('numero').value;
    var anno   = document.getElementById('anno').value;

    if (titolo === '') {
        alert('Inserisci il titolo del fumetto!');
        return false;
    }

    if (autore === '') {
        alert('Inserisci il nome dell\'autore!');
        return false;
    }

    if (numero === '' || parseInt(numero) <= 0) {
        alert('Inserisci un numero valido (maggiore di 0)!');
        return false;
    }

    var annoCorrente = new Date().getFullYear();
    if (anno === '' || parseInt(anno) < 1900 || parseInt(anno) > annoCorrente) {
        alert('Inserisci un anno valido (tra 1900 e ' + annoCorrente + ')!');
        return false;
    }

    return true;
}

// ===========================
// CONFERMA ELIMINAZIONE
// ===========================
function confermaElimina() {
    return confirm('Sei sicuro di voler eliminare questo fumetto?');
}

// ===========================
// Aggiunge listener per chiudere con tasto Invio
// ===========================
document.addEventListener('DOMContentLoaded', function() {
    // Evidenzia il campo con errore quando è vuoto (feedback visivo)
    var inputs = document.querySelectorAll('input');
    inputs.forEach(function(input) {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '' && this.type !== 'hidden') {
                this.style.borderColor = '#e74c3c';
            } else {
                this.style.borderColor = '#ddd';
            }
        });

        input.addEventListener('focus', function() {
            this.style.borderColor = '#3a86e8';
        });
    });
});


// ===========================
// GESTIONE DARK MODE / LIGHT MODE
// ===========================
function toggleTema() {
    var body = document.body;
    var btnTheme = document.getElementById('btn-theme');

    // Attiva o disattiva la classe dark-mode sul body
    body.classList.toggle('dark-mode');

    // Cambia l'icona del sole/luna e salva la preferenza
    if (body.classList.contains('dark-mode')) {
        if (btnTheme) btnTheme.innerText = '☀️';
        localStorage.setItem('tema', 'dark');
    } else {
        if (btnTheme) btnTheme.innerText = '🌙';
        localStorage.setItem('tema', 'light');
    }
}

// Controlla la preferenza salvata all'avvio della pagina
document.addEventListener('DOMContentLoaded', function() {
    var temaSalvato = localStorage.getItem('tema');
    var btnTheme = document.getElementById('btn-theme');

    // Se l'utente aveva scelto il tema scuro, applicalo subito
    if (temaSalvato === 'dark') {
        document.body.classList.add('dark-mode');
        if (btnTheme) btnTheme.innerText = '☀️';
    }
});