<?php
// ============================================================
// RAPIDO - Affectation d'un chauffeur à une course
// ============================================================
require_once 'config.php';

$page_title = 'Affecter un chauffeur';
$erreurs    = [];

// ------ Traitement du formulaire ------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $course_id    = intval($_POST['course_id']    ?? 0);
    $chauffeur_id = intval($_POST['chauffeur_id'] ?? 0);

    // ---- Validation ----
    if ($course_id <= 0) {
        $erreurs[] = 'Veuillez sélectionner une course valide.';
    }
    if ($chauffeur_id <= 0) {
        $erreurs[] = 'Veuillez sélectionner un chauffeur.';
    }

    if (empty($erreurs)) {
        // Vérifier que la course est bien "en attente"
        $check_sql = "SELECT id FROM courses WHERE id = {$course_id} AND statut = 'en attente'";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) === 0) {
            $erreurs[] = 'Cette course n\'est plus disponible pour une affectation.';
        } else {
            // Vérifier que le chauffeur existe
            $chk_ch = mysqli_query($conn, "SELECT id FROM chauffeurs WHERE id = {$chauffeur_id}");
            if (mysqli_num_rows($chk_ch) === 0) {
                $erreurs[] = 'Le chauffeur sélectionné est introuvable.';
            } else {
                // Mise à jour : affectation + passage en statut "en cours"
                $sql = "UPDATE courses
                        SET chauffeur_id = {$chauffeur_id}, statut = 'en cours'
                        WHERE id = {$course_id} AND statut = 'en attente'";

                if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0) {
                    mysqli_close($conn);
                    header("Location: index.php?msg=Chauffeur+affecté+et+course+%23{$course_id}+démarrée+!&type=success");
                    exit;
                } else {
                    $erreurs[] = 'Erreur lors de l\'affectation. Veuillez réessayer.';
                }
            }
        }
    }
}

// ------ Courses en attente ------
$sql_courses = "SELECT id, depart, arrivee, date_heure
                FROM courses
                WHERE statut = 'en attente'
                ORDER BY date_heure ASC";
$res_courses = mysqli_query($conn, $sql_courses);

// ------ Tous les chauffeurs ------
$sql_chauf = "SELECT id, nom, prenom, vehicule
              FROM chauffeurs
              ORDER BY nom, prenom";
$res_chauf = mysqli_query($conn, $sql_chauf);

// Pré-sélection depuis le tableau de bord
$preselect = intval($_GET['preselect'] ?? 0);

include 'includes/header.php';
?>

<!-- ========== PAGE HEADER ========== -->
<div class="page-header">
    <div class="container">
        <h1><?php echo icon("person-check"); ?>Affecter un chauffeur</h1>
        <p class="mb-0 opacity-75">Assigner un chauffeur à une course en attente</p>
    </div>
</div>

<div class="container pb-5">

    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Affecter un chauffeur</li>
        </ol>
    </nav>

    <?php afficher_message(); ?>

    <!-- Erreurs -->
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <?php echo icon("exclamation-triangle"); ?><strong>Erreur :</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($erreurs as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($res_courses) === 0): ?>
        <div class="alert alert-warning text-center py-4">
            <?php echo icon("clock"); ?>
            <strong>Aucune course en attente</strong><br>
            <small>Toutes les courses ont déjà été prises en charge.</small><br>
            <a href="ajouter.php" class="btn btn-rapido mt-3">
                <?php echo icon("plus-circle"); ?>Créer une nouvelle course
            </a>
        </div>
    <?php else: ?>

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <?php echo icon("person-check"); ?><strong>Formulaire d'affectation</strong>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="affecter.php">

                            <!-- Sélection de la course -->
                            <div class="mb-4">
                                <label for="course_id" class="form-label fw-semibold">
                                    <?php echo icon("car-front"); ?>
                                    Course en attente <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="course_id" name="course_id" required>
                                    <option value="">-- Sélectionner une course --</option>
                                    <?php
                                    // Réinitialiser le pointeur si besoin
                                    mysqli_data_seek($res_courses, 0);
                                    while ($c = mysqli_fetch_assoc($res_courses)):
                                        $sel = ($preselect === (int)$c['id'] || (isset($_POST['course_id']) && (int)$_POST['course_id'] === (int)$c['id'])) ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo (int)$c['id']; ?>" <?php echo $sel; ?>>
                                            #<?php echo (int)$c['id']; ?> —
                                            <?php echo htmlspecialchars($c['depart']); ?> →
                                            <?php echo htmlspecialchars($c['arrivee']); ?>
                                            (<?php echo date('d/m/Y H:i', strtotime($c['date_heure'])); ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <div class="form-text">Seules les courses avec le statut «&nbsp;En attente&nbsp;» sont listées.</div>
                            </div>

                            <!-- Sélection du chauffeur -->
                            <div class="mb-4">
                                <label for="chauffeur_id" class="form-label fw-semibold">
                                    <?php echo icon("person-badge"); ?>
                                    Chauffeur disponible <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="chauffeur_id" name="chauffeur_id" required>
                                    <option value="">-- Sélectionner un chauffeur --</option>
                                    <?php while ($ch = mysqli_fetch_assoc($res_chauf)):
                                        $sel_ch = (isset($_POST['chauffeur_id']) && (int)$_POST['chauffeur_id'] === (int)$ch['id']) ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo (int)$ch['id']; ?>" <?php echo $sel_ch; ?>>
                                            <?php echo htmlspecialchars($ch['prenom'] . ' ' . $ch['nom']); ?>
                                            <?php if ($ch['vehicule']): ?> — <?php echo htmlspecialchars($ch['vehicule']); ?><?php endif; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="alert alert-info py-2 small">
                                <?php echo icon("info-circle"); ?>
                                L'affectation passera automatiquement la course au statut <strong>«&nbsp;En cours&nbsp;»</strong>.
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success flex-fill">
                                    <?php echo icon("check-lg"); ?>Affecter le chauffeur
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

    <?php endif; ?>
</div>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>
