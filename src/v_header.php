<?php

/* 
 * 
 * Mon Entete
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

$navItems = [
    ['label' => 'Accueil',      'href' => 'index.php'           ],
    ['label' => 'Réalisations', 'href' => 'realisations.php'    ],
    ['label' => 'CV',           'href' => 'monCv.php'           ],
    ['label' => 'Contact',      'href' => 'contact.php'         ],
];
?>
<header class="navbar">
  <div class="container nav-container">
    <a href="<?= $basePath ?>index.php" class="brand">
      <span class="brand-name">MAB</span>
    </a>

    <button class="nav-toggle" aria-label="Ouvrir le menu" aria-expanded="false" onclick="this.nextElementSibling.classList.toggle('open')">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav-menu">
      <ul class="nav-list">
        <?php foreach ($navItems as $item): ?>
          <?php $isActive = ($currentPage === $item['href']) ? 'active' : ''; ?>
          <li>
            <a href="<?= $basePath . $item['href'] ?>" class="nav-link <?= $isActive ?>">
              <span class="nav-code"><?= $item['code'] ?></span>
              <span><?= $item['label'] ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</header>