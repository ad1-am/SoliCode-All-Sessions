<?php 
require_once 'fonctions.php';
$categories=get_categories();
$articles=get_derniers_articles();
require 'index_template.php';
