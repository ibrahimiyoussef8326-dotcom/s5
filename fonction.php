<?php

/**
 * ترجع قائمة آخر المقالات
 * @return array
 */

function get_derniers_produits(){
    return [
        ['nom' => 'Croquettes Poulet Chat', 'prix' => 120],
        ['nom' => 'Laisse Rétractable Chien', 'prix' => 95],
    ];
}



/**
 * ترجع قائمة التصنيفات المتاحة
 * @return array
 */

 function get_categories(){
    return ['Chats', 'Chiens'];
 }




 /*Lire et décoder un fichier avec file_get_contents et json_decode */
 function get_produit() {
    $fichier=__DIR__ . 'data.json';

    if (!file_exists($fichier)){
        return [];
    }

    $contenu_json= file_get_contents($fichier);
    $produits=json_decode($contenu_json,true);
    return is_array($produits) ? $produits : [];
 }





function get_derniers_articles(){
    return [
        [
            'id' => 1,
            'titre' => 'Comment structurer ses composants UI avec Atomic Design ?',
            'contenu' => 'Découvrez les concepts fondamentaux pour concevoir des composants modulaires.',
            'image' => 'article-example.png',
            'date_creation' => '2026-02-14',
            'categorie_libelle' => 'Développement',
            'categorie_couleur' => 'bleu'
        ],
        [
            'id' => 2,
            'titre' => 'Maîtriser les micro-interactions UX',
            'contenu' => 'Une interface belle n\'est pas suffisante : découvrez comment améliorer l\'expérience.',
            'image' => 'article-example.png',
            'date_creation' => '2026-02-10',
            'categorie_libelle' => 'Design UI/UX',
            'categorie_couleur' => 'rose'
        ]
    ];
}

 