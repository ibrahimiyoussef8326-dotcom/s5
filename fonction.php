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



 