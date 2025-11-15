<?php
require_once __DIR__ . '/functions.php';

$result = null;
$error = null;
$unknown = false;
$knownList = [];
$word = '';
$direction = '';

// Si l'utilisateur envoie le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $word = $_POST['word'] ?? '';
    $direction = $_POST['direction'] ?? '';

    if (trim($word) === '') {
        $error = "Veuillez saisir un mot.";
    } elseif (!in_array($direction, ['toEnglish', 'toFrench'], true)) {
        $error = "Veuillez choisir un sens de traduction.";
    } else {

        $translation = translate($word, $direction);

        if ($translation === null) {
            $unknown = true;
            $knownList = getKnownWords($direction);
        } else {
            $result = [
                'original' => $word,
                'translation' => $translation,
                'direction' => $direction
            ];
        }
    }
}

// Affichage du template
include __DIR__ . '/template.phtml';