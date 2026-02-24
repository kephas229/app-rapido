<?php
// ============================================================
// RAPIDO - Ajout d'une nouvelle course
// ============================================================
require_once 'config.php';

$page_title = 'Nouvelle course';
$erreurs = [];
$success  = false;

// ------ Traitement du formulaire ------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage des champs
    $depart     = isset($_POST['depart'])     ? trim($_POST['depart'])     : '';
    $arrivee    = isset($_POST['arrivee'])    ? trim($_POST['arrivee'])    : '';
    $date_heure = isset($_POST['date_heure']) ? trim($_POST['date_heure']) : '';

    // ---- Validation ----
    if (empty($depart)) {
        $erreurs[] = 'Le lieu de départ est obligatoire.';
    }
    if (empty($arrivee)) {
        $erreurs[] = 'Le lieu d\'arrivée est obligatoire.';
    }
    if ($depart && $arrivee && strtolower($depart) === strtolower($arrivee)) {
        $erreurs[] = 'Le lieu de départ et d\'arrivée ne peuvent pas être identiques.';
    }
    if (empty($date_heure)) {
        $erreurs[] = 'La date et l\'heure sont obligatoires.';
    }

    // ---- Insertion si pas d'erreurs ----
    if (empty($erreurs)) {
        $depart_safe     = clean_string($conn, $depart);
        $arrivee_safe    = clean_string($conn, $arrivee);
        $date_heure_safe = clean_string($conn, $date_heure);

        $sql = "INSERT INTO courses (depart, arrivee, date_heure, statut)
                VALUES ('{$depart_safe}', '{$arrivee_safe}', '{$date_heure_safe}', 'en attente')";

        if (mysqli_query($conn, $sql)) {
            $new_id = mysqli_insert_id($conn);
            mysqli_close($conn);
            header("Location: index.php?msg=Course+%23{$new_id}+ajoutée+avec+succès+!&type=success");
            exit;
        } else {
            $erreurs[] = 'Erreur lors de l\'enregistrement. Veuillez réessayer.';
        }
    }
}

include 'includes/header.php';
?>

<!-- ========== PAGE HEADER ========== -->
<div class="page-header">
    <div class="container">
        <h1><?php echo icon("plus-circle"); ?>Nouvelle course</h1>
        <p class="mb-0 opacity-75">Enregistrer une nouvelle course de taxi interurbain</p>
    </div>
</div>

<div class="container pb-5">

    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Nouvelle course</li>
        </ol>
    </nav>

    <!-- Erreurs -->
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <?php echo icon("exclamation-triangle"); ?><strong>Erreurs de saisie :</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($erreurs as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <?php echo icon("map"); ?><strong>Détails de la course</strong>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="ajouter.php" novalidate>

                        <!-- Départ -->
                        <div class="mb-3">
                            <label for="depart" class="form-label fw-semibold">
                                <?php echo icon("geo-alt-fill"); ?>Lieu de départ <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control <?php echo (!empty($erreurs) && empty(trim($_POST['depart'] ?? ''))) ? 'is-invalid' : ''; ?>"
                                   id="depart"
                                   name="depart"
                                   placeholder="Ex : Cotonou, Gare de Jonquet"
                                   value="<?php echo htmlspecialchars($_POST['depart'] ?? ''); ?>"
                                   required
                                   maxlength="150">
                            <div class="invalid-feedback">Veuillez saisir le lieu de départ.</div>
                        </div>

                        <!-- Arrivée -->
                        <div class="mb-3">
                            <label for="arrivee" class="form-label fw-semibold">
                                <?php echo icon("geo-fill"); ?>Lieu d'arrivée <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control <?php echo (!empty($erreurs) && empty(trim($_POST['arrivee'] ?? ''))) ? 'is-invalid' : ''; ?>"
                                   id="arrivee"
                                   name="arrivee"
                                   placeholder="Ex : Porto-Novo, Gare routière"
                                   value="<?php echo htmlspecialchars($_POST['arrivee'] ?? ''); ?>"
                                   required
                                   maxlength="150">
                            <div class="invalid-feedback">Veuillez saisir le lieu d'arrivée.</div>
                        </div>

                        <!-- Date et heure -->
                        <div class="mb-4">
                            <label for="date_heure" class="form-label fw-semibold">
                                <?php echo icon("calendar-event"); ?>Date et heure de départ <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local"
                                   class="form-control"
                                   id="date_heure"
                                   name="date_heure"
                                   value="<?php echo htmlspecialchars($_POST['date_heure'] ?? date('Y-m-d\TH:i')); ?>"
                                   required>
                        </div>

                        <!-- Info statut -->
                        <div class="alert alert-info py-2 small">
                            <?php echo icon("info-circle"); ?>
                            La course sera créée avec le statut <strong>«&nbsp;En attente&nbsp;»</strong>.
                            Vous pourrez lui affecter un chauffeur depuis la page dédiée.
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-rapido flex-fill">
                                <?php echo icon("check-lg"); ?>Enregistrer la course
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <?php echo icon("arrow-left"); ?>Annuler
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>
