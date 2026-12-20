<?php
$currentPage = preg_replace('/\.(php|html?|htm)$/i', '', basename($_SERVER['PHP_SELF'] ?? 'index.php')) . '.html';
$navItems = [
  'index.html' => 'Home',
  'genomics.html' => 'History',
  'ventures.html' => 'Ventures',
  'programs.html' => 'Programs',
  'team.html' => 'Team',
  'investors.html' => 'Investors',
  'press.html' => 'Press',
  'contact.html' => 'Contact',
];
?>
<header class="home-mast">
  <h1 class="home-brand">
    <a href="index.html" style="color:inherit;text-decoration:none;display:inline-flex;align-items:center;gap:8px;">
      <img src="icons/sibiliant-32x.png" width="32" height="32" alt="" />
      SIBILIANT TECHNOLOGIES
    </a>
  </h1>
</header>
<nav class="home-nav" aria-label="Sibiliant site">
  <ul>
<?php foreach ($navItems as $href => $label): ?>
<?php $active = ($currentPage === $href); ?>
    <li><a<?php if ($active) echo ' class="is-here" aria-current="page"'; ?> href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($label) ?></a></li>
<?php endforeach; ?>
  </ul>
</nav>
