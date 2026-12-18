<?php

/* 
 * 
 * Mon Entete
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>
    
    <head>
        <link rel="stylesheet" href="style.css"/> 
        <meta charset="UTF-8">
        <title>monPortfolio</title>
    </head>
    
        
    <?php $navItems = [
    ['label' => 'Accueil',      'href' => 'index.php'           ],
    ['label' => 'Réalisations', 'href' => 'realisations.php'    ],
    ['label' => 'CV',           'href' => 'monCv.php'           ],
    ['label' => 'Contact',      'href' => 'contact.php'         ],
    ];
    ?>
    <header class="navbar">
<nav class="navbar">
        <div class="logo">MAB Portfolio</div>
        <ul class="nav-links">
            <li><a href="http://localhost/monPortfolio/public/index.php">Accueil</a></li>
            <li><a href="http://localhost/monPortfolio/public/realisation.php">Réalisation</a></li>
            <li><a href="http://localhost/monPortfolio/public/v_cv.php">CV</a></li>
            <li><a href="http://localhost/monPortfolio/public/projet.php">Projets</a></li>
            <li><a href="http://localhost/monPortfolio/public/contact.php">Contact</a></li>
        </ul>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
    
    
       
</header>   
        <body class="main">
