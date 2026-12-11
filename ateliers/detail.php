<?php

require_once __DIR__.'/../config.php';
include_once PROJECT_ROOT.'/donnees.php';
include_once PROJECT_ROOT.'/fonctions.php';

$identifiant = $_GET['id'] ?? '';
$atelier = trouverAtelier($identifiant, $ateliers);

if ($atelier === null) {
    http_response_code(404);
    $pageTitle = 'Atelier introuvable';
} else {
    $pageTitle = $atelier['titre'];
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
    $statut = statutAtelier($places);
}

include_once PROJECT_ROOT.'/fragments/header.php';
?>
<?php if ($atelier === null) { ?>
    <h1>Atelier introuvable</h1>
    <p>Vérifiez l’identifiant ou revenez au programme.</p>
<?php } else { ?>
    <h1><?php echo htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <p>Jour : <?php echo $atelier['jour']; ?></p>
    <p>Places restantes : <?php echo $places; ?></p>
    <p>Statut : <?php echo htmlspecialchars($statut, ENT_QUOTES, 'UTF-8'); ?></p>

    <?php if ($places > 0) { ?>
        <a href="<?php echo BASE_URL; ?>/ateliers/participation.php?id=<?php echo urlencode($atelier['id']); ?>">Demander à participer</a>
    <?php } else { ?>
        <p>Cet atelier est complet.</p>
    <?php } ?>
<?php } ?>

<p><a href="<?php echo BASE_URL; ?>/index.php">Retour au programme</a></p>
<?php require_once PROJECT_ROOT.'/fragments/footer.php'; ?>
