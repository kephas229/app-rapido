<?php
// ============================================================
// RAPIDO - Configuration de la base de données
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Modifier selon votre config
define('DB_PASS', '');           // Modifier selon votre config
define('DB_NAME', 'rapido');
define('APP_NAME', 'RAPIDO');

// Chargement des icônes SVG inline
require_once __DIR__ . '/includes/icons.php';

// Connexion à la base de données
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // En production : message générique sans détails techniques
    die('<div class="alert alert-danger text-center m-5">Erreur de connexion au serveur. Veuillez réessayer plus tard.</div>');
}

// Encodage UTF-8
mysqli_set_charset($conn, 'utf8mb4');

// ============================================================
// Fonctions utilitaires
// ============================================================

/**
 * Nettoie une chaîne de caractères (protection XSS + SQLi)
 */
function clean_string($conn, $value) {
    $value = trim($value);
    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($conn, $value);
}

/**
 * Retourne le badge Bootstrap selon le statut d'une course
 */
function get_badge_statut($statut) {
    switch ($statut) {
        case 'en attente':
            return '<span class="badge bg-warning text-dark">' . icon('clock', 'me-1') . 'En attente</span>';
        case 'en cours':
            return '<span class="badge bg-success">' . icon('car-front', 'me-1') . 'En cours</span>';
        case 'terminée':
            return '<span class="badge bg-secondary">' . icon('check-circle', 'me-1') . 'Terminée</span>';
        default:
            return '<span class="badge bg-light text-dark">' . htmlspecialchars($statut) . '</span>';
    }
}

/**
 * Affiche un message flash (succès ou erreur) via GET
 */
function afficher_message() {
    if (isset($_GET['msg'])) {
        $type    = (isset($_GET['type']) && $_GET['type'] === 'error') ? 'danger' : 'success';
        $ic      = ($type === 'danger') ? icon('exclamation-triangle', 'me-2') : icon('check-circle', 'me-2');
        $msg     = htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8');
        echo "<div class=\"alert alert-{$type} alert-dismissible fade show\" role=\"alert\">
                {$ic}{$msg}
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
              </div>";
    }
}
