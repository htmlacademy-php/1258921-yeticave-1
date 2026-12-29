<?php
/**
 *  @var array $categories
*/
?>
<nav class="nav">
    <ul class="nav__list container">
        <?php foreach ($categories as $item): ?>
            <li class="nav__item <?= (int)($_GET['category'] ?? 0) === (int)$item['id'] ? 'nav__item--current' : '' ?>">
                <a href="all-lots.php?category=<?= (int)$item['id'] ?>"><?= hsc($item['title']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
