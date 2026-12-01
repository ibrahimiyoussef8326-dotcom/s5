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