<?php 


require_once 'fonction.php';

$produits = get_derniers_produits();
$categories = get_categories();

require 'template.php';