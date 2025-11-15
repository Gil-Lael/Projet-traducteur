<?php
// functions.php

// Renvoie le dictionnaire complet
function getDictionary(): array {
    return [
        'fr_to_en' => [
           'chat' => 'cat',
            'chien' => 'dog',
            'maison' => 'house',
            'voiture' => 'car',
            'arbre' => 'tree',
            'soleil' => 'sun',
            'lune' => 'moon',
            'mer' => 'sea',
            'montagne' => 'mountain',
            'ordinateur' => 'computer',
            'telephone' => 'phone',
            'table' => 'table',
            'chaise' => 'chair',
            'porte' => 'door',
            'fenetre' => 'window',
            'livre' => 'book',
            'stylo' => 'pen',
            'ville' => 'city',
            'pays' => 'country',
            'ecole' => 'school',
            'ami' => 'friend',
            'famille' => 'family',
            'professeur' => 'teacher',
            'eleve' => 'student',
            'travail' => 'work',
            'argent' => 'money',
            'eau' => 'water',
            'feu' => 'fire',
            'terre' => 'earth',
            'vent' => 'wind',
            'rouge' => 'red',
            'bleu' => 'blue',
            'vert' => 'green',
            'noir' => 'black',
            'blanc' => 'white',
            'beau' => 'beautiful',
            'rapide' => 'fast',
            'lent' => 'slow',
            'fort' => 'strong',
            'faible' => 'weak',
            'grand' => 'tall',
            'petit' => 'small',
            'froid' => 'cold',
            'chaud' => 'hot',
            'manger' => 'eat',
            'boire' => 'drink',
            'marcher' => 'walk',
            'parler' => 'talk',
            'dormir' => 'sleep'
        ],
        'en_to_fr' => [
            'cat' => 'chat',
            'dog' => 'chien',
            'house' => 'maison',
            'car' => 'voiture',
            'tree' => 'arbre',
            'sun' => 'soleil',
            'moon' => 'lune',
            'sea' => 'mer',
            'mountain' => 'montagne',
            'computer' => 'ordinateur',
            'phone' => 'telephone',
            'table' => 'table',
            'chair' => 'chaise',
            'door' => 'porte',
            'window' => 'fenetre',
            'book' => 'livre',
            'pen' => 'stylo',
            'city' => 'ville',
            'country' => 'pays',
            'school' => 'ecole',
            'friend' => 'ami',
            'family' => 'famille',
            'teacher' => 'professeur',
            'student' => 'eleve',
            'work' => 'travail',
            'money' => 'argent',
            'water' => 'eau',
            'fire' => 'feu',
            'earth' => 'terre',
            'wind' => 'vent',
            'red' => 'rouge',
            'blue' => 'bleu',
            'green' => 'vert',
            'black' =>  'noir',
            'white' => 'blanc',
            'beautiful' => 'beau',
            'fast' => 'rapide',
            'slow' => 'lent',
            'strong' => 'fort',
            'weak' => 'faible',
            'tall' => 'grand',
            'small' => 'petit',
            'cold' => 'froid',
            'hot' => 'chaud',
            'eat' => 'manger',
            'drink' => 'boire',
            'walk' => 'marcher',
            'talk' => 'parler',
            'sleep' => 'dormir'
        ],
    ];
}

// Normalisation : minuscules, accents, espaces
function normalizeWord(string $w): string {
    $w = trim($w);
    $w = mb_strtolower($w, 'UTF-8');

    // Remplacement des accents
    $map = [
        'à'=>'a','â'=>'a','ä'=>'a','á'=>'a','ã'=>'a','å'=>'a',
        'ç'=>'c',
        'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
        'ó'=>'o','ò'=>'o','ô'=>'o','ö'=>'o','õ'=>'o',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
        'ÿ'=>'y'
    ];
    $w = strtr($w, $map);

    $w = preg_replace('/\s+/', ' ', $w);

    return $w;
}

// Renvoie les mots connus dans un sens donné
function getKnownWords(string $direction): array {
    $dict = getDictionary();
    if ($direction === 'toEnglish') {
        return array_keys($dict['fr_to_en']);
    }
    return array_keys($dict['en_to_fr']);
}

// Fonction de traduction principale
function translate(string $word, string $direction) {
    $dict = getDictionary();
    $w = normalizeWord($word);

    if ($direction === 'toEnglish') {
        return $dict['fr_to_en'][$w] ?? null;
    }
    return $dict['en_to_fr'][$w] ?? null;
}