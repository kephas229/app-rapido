<?php
// ============================================================
// RAPIDO - Suppression d'une course
// Confirmation faite côté JavaScript (index.php)
// ============================================================
require_once 'config.php';

// Seules les requêtes GET avec un ID valide sont acceptées
if (!isset($_GET['id']) || intval($_GET['id']) <= 0) {
    header('Location: index.php?msg=Requête+invalide.&type=error');
    exit;
}

$id = intval($_GET['id']);

// Vérifier que la course existe avant de supprimer
$check = mysqli_query($conn, "SELECT id, depart, arrivee FROM courses WHERE id = {$id}");

if (mysqli_num_rows($check) === 0) {
    mysqli_close($conn);
    header('Location: index.php?msg=Course+introuvable.&type=error');
    exit;
}

$course = mysqli_fetch_assoc($check);

// Suppression
$sql = "DELETE FROM courses WHERE id = {$id}";

if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0) {
    $msg = urlencode('Course #' . $id . ' (' . $course['depart'] . ' → ' . $course['arrivee'] . ') supprimée.');
    mysqli_close($conn);
    header("Location: index.php?msg={$msg}&type=success");
} else {
    mysqli_close($conn);
    header("Location: index.php?msg=Erreur+lors+de+la+suppression.&type=error");
}
exit;
