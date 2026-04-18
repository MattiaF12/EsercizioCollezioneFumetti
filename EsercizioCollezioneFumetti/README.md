# Collezione Fumetti - Istruzioni di installazione

## Requisiti
- PHP 7.4 o superiore
- MySQL 5.7 o superiore
- Server web (Apache/Nginx) oppure XAMPP/WAMP per test locale

---

## Struttura file

```
fumetti/
├── config.php       → Configurazione connessione al database
├── index.php        → Pagina login e registrazione
├── dashboard.php    → Dashboard utente (aggiunta e lista fumetti)
├── logout.php       → Script per il logout
├── style.css        → Stile CSS di tutto il sito
├── script.js        → Validazioni JavaScript e toggle visivi
└── database.sql     → Script SQL per creare il database e le tabelle
```

---

## Installazione passo-passo

### 1. Crea il database
Apri phpMyAdmin (o la console MySQL) ed esegui il file `database.sql`:
```sql
source /percorso/del/file/database.sql
```
Oppure incolla il contenuto del file direttamente nel pannello SQL di phpMyAdmin.

### 2. Configura la connessione
Apri `config.php` e modifica queste righe con i tuoi dati:
```php
define('DB_USER', 'root');   // il tuo utente MySQL
define('DB_PASS', '');       // la tua password MySQL
```

### 3. Copia i file
Metti tutti i file nella cartella del tuo server web:
- Con XAMPP: `C:/xampp/htdocs/fumetti/`
- Con WAMP: `C:/wamp/www/fumetti/`

### 4. Apri nel browser
```
http://localhost/fumetti/
```

---

## Funzionalità

### Login / Registrazione
- Registrazione con username, email e password (hashata con bcrypt)
- Login con sessioni PHP
- Validazione lato client (JavaScript) e lato server (PHP)

### Dashboard
- Mostra il totale dei fumetti in collezione
- Form per aggiungere un fumetto (titolo, autore, numero, anno)
- Lista di tutti i fumetti inseriti con possibilità di eliminazione
- Sezioni apribili/chiudibili con toggle JavaScript

### Responsive
- Layout adattivo per mobile e desktop
- Su mobile la tabella si trasforma in card

---

## Struttura Database

**Tabella `utenti`**
| Campo | Tipo | Note |
|-------|------|------|
| id | INT | Primary key, auto increment |
| username | VARCHAR(50) | Unique |
| email | VARCHAR(100) | Unique |
| password | VARCHAR(255) | Hash bcrypt |
| data_registrazione | DATETIME | Auto |

**Tabella `fumetti`**
| Campo | Tipo | Note |
|-------|------|------|
| id | INT | Primary key, auto increment |
| utente_id | INT | Foreign key → utenti.id |
| titolo | VARCHAR(150) | |
| autore | VARCHAR(100) | |
| numero | INT | |
| anno | YEAR | |
| data_inserimento | DATETIME | Auto |
