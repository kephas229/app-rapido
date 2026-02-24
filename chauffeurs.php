<?php
// ============================================================
// RAPIDO - Gestion des chauffeurs
// ============================================================
require_once 'config.php';

$page_title = 'Chauffeurs';
$erreurs    = [];

// ------ Ajout chauffeur ------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'ajouter') {

    $nom        = isset($_POST['nom'])    ? trim($_POST['nom'])    : '';
    $prenom     = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $telephone  = isset($_POST['tel'])    ? trim($_POST['tel'])    : '';
    $permis     = isset($_POST['permis']) ? trim($_POST['permis']) : '';
    $vehicule   = isset($_POST['vehicule']) ? trim($_POST['vehicule']) : '';

    if (empty($nom))    $erreurs[] = 'Le nom est obligatoire.';
    if (empty($prenom)) $erreurs[] = 'Le prénom est obligatoire.';

    if (empty($erreurs)) {
        $nom_s      = clean_string($conn, $nom);
        $prenom_s   = clean_string($conn, $prenom);
        $tel_s      = clean_string($conn, $telephone);
        $permis_s   = clean_string($conn, $permis);
        $vehicule_s = clean_string($conn, $vehicule);

        $sql = "INSERT INTO chauffeurs (nom, prenom, telephone, numero_permis, vehicule)
                VALUES ('{$nom_s}', '{$prenom_s}', '{$tel_s}', '{$permis_s}', '{$vehicule_s}')";

        if (mysqli_query($conn, $sql)) {
            mysqli_close($conn);
            header('Location: chauffeurs.php?msg=Chauffeur+ajouté+avec+succès+!&type=success');
            exit;
        } else {
            $erreurs[] = 'Erreur lors de l\'enregistrement.';
        }
    }
}

// ------ Suppression chauffeur ------
if (isset($_GET['suppr']) && intval($_GET['suppr']) > 0) {
    $sid = intval($_GET['suppr']);
    // Vérifier qu'il n'a pas de course en cours
    $chk = mysqli_query($conn, "SELECT id FROM courses WHERE chauffeur_id = {$sid} AND statut = 'en cours'");
    if (mysqli_num_rows($chk) > 0) {
        header("Location: chauffeurs.php?msg=Impossible+de+supprimer+:+ce+chauffeur+a+une+course+en+cours.&type=error");
        exit;
    }
    mysqli_query($conn, "DELETE FROM chauffeurs WHERE id = {$sid}");
    header("Location: chauffeurs.php?msg=Chauffeur+supprimé.&type=success");
    exit;
}

// ------ Liste des chauffeurs avec stats ------
$sql = "SELECT ch.id, ch.nom, ch.prenom, ch.telephone, ch.vehicule,
               COUNT(c.id) AS total_courses,
               SUM(c.statut = 'en cours') AS en_cours
        FROM chauffeurs ch
        LEFT JOIN courses c ON ch.id = c.chauffeur_id
        GROUP BY ch.id
        ORDER BY ch.nom, ch.prenom";
$result = mysqli_query($conn, $sql);

include 'includes/header.php';
?>

<!-- ========== PAGE HEADER ========== -->
<div class="page-header">
    <div class="container">
        <h1><?php echo icon("people"); ?>Gestion des chauffeurs</h1>
        <p class="mb-0 opacity-75">Ajouter et gérer les chauffeurs disponibles</p>
    </div>
</div>

<div class="container pb-5">

    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Chauffeurs</li>
        </ol>
    </nav>

    <?php afficher_message(); ?>

    <!-- Erreurs -->
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <?php echo icon("exclamation-triangle"); ?>
            <ul class="mb-0 mt-1">
                <?php foreach ($erreurs as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Formulaire ajout -->
        <div class="col-md-4">
            <div class="card sticky-top" style="top:80px">
                <div class="card-header bg-warning text-dark">
                    <?php echo icon("person-plus"); ?><strong>Ajouter un chauffeur</strong>
                </div>
                <div class="card-body p-3">
                    <form method="POST" action="chauffeurs.php">
                        <input type="hidden" name="action" value="ajouter">

                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="nom"
                                   value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>"
                                   placeholder="Nom de famille" maxlength="100" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="prenom"
                                   value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>"
                                   placeholder="Prénom" maxlength="100" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Téléphone</label>
                            <input type="tel" class="form-control form-control-sm" name="tel"
                                   value="<?php echo htmlspecialchars($_POST['tel'] ?? ''); ?>"
                                   placeholder="+229 97 00 00 00" maxlength="20">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">N° Permis</label>
                            <input type="text" class="form-control form-control-sm" name="permis"
                                   value="<?php echo htmlspecialchars($_POST['permis'] ?? ''); ?>"
                                   placeholder="BJ-2024-XXX" maxlength="50">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Véhicule</label>
                            <input type="text" class="form-control form-control-sm" name="vehicule"
                                   value="<?php echo htmlspecialchars($_POST['vehicule'] ?? ''); ?>"
                                   placeholder="Marque Modèle - Couleur" maxlength="100">
                        </div>
                        <button type="submit" class="btn btn-rapido w-100 btn-sm">
                            <?php echo icon("plus-circle"); ?>Enregistrer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des chauffeurs -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white d-flex justify-content-between">
                    <span><?php echo icon("people"); ?>Liste des chauffeurs</span>
                    <span class="badge bg-secondary"><?php echo mysqli_num_rows($result); ?></span>
                </div>
                <div class="card-body p-0">
                    <?php if (mysqli_num_rows($result) === 0): ?>
                        <div class="text-center text-muted py-4">
                            <?php echo icon("person-x"); ?>Aucun chauffeur enregistré.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Chauffeur</th>
                                        <th>Téléphone</th>
                                        <th>Véhicule</th>
                                        <th class="text-center">Courses</th>
                                        <th class="text-center">Statut</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($ch = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><small class="text-muted">#<?php echo (int)$ch['id']; ?></small></td>
                                            <td>
                                                <?php echo icon("person-circle"); ?>
                                                <strong><?php echo htmlspecialchars($ch['prenom'] . ' ' . $ch['nom']); ?></strong>
                                            </td>
                                            <td><small><?php echo htmlspecialchars($ch['telephone'] ?: '—'); ?></small></td>
                                            <td><small><?php echo htmlspecialchars($ch['vehicule'] ?: '—'); ?></small></td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark"><?php echo (int)$ch['total_courses']; ?></span>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($ch['en_cours'] > 0): ?>
                                                    <span class="badge bg-success">En course</span>
                                                <?php else: ?>
                                                    <span class="badge bg-light text-dark">Disponible</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="chauffeurs.php?suppr=<?php echo (int)$ch['id']; ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Supprimer <?php echo htmlspecialchars($ch['prenom'] . ' ' . $ch['nom'], ENT_QUOTES); ?> ?')">
                                                    <?php echo icon("trash"); ?>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>
