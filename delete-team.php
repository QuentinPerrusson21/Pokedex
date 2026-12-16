<?php
// Étape 7, bonus ★★★ : POST delete-team.php (le bouton « Supprimer » de my-teams.php) supprime une équipe.

require __DIR__ . '/src/db.php';

// TODO 5 : si la requête est un POST, supprimer l'équipe (ses membres partent avec, ON DELETE CASCADE).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statement = getDb()->prepare('DELETE FROM team WHERE id = :id');
    $statement->execute(['id' => (int) ($_POST['id'] ?? 0)]);
}

// Fourni : retour à la liste (avec le message seulement si la requête était un POST).
header('Location: my-teams.php' . ($_SERVER['REQUEST_METHOD'] === 'POST' ? '?deleted=1' : ''));
exit;
