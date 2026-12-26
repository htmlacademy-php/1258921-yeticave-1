<?php

declare(strict_types=1);

/**
 * @var array $lot
 * @var array $categories
 */

$price = (int)($lot['price'] ?? $lot['start_price']);
$min_bet = $price + (int)$lot['bid_increment'];
[$hours, $minutes] = get_dt_range($lot['expiration_date']);
?>
<nav class="nav">
    <ul class="nav__list container">
        <?php foreach ($categories as $category): ?>
            <li class="nav__item">
                <a href="pages/all-lots.html"><?= hsc($category['title']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
<section class="lot-item container">
    <h2><?= hsc($lot['title']) ?></h2>
    <div class="lot-item__content">
        <div class="lot-item__left">
            <div class="lot-item__image">
                <img src="<?= hsc($lot['image_src'] ?? '') ?>" width="730" height="548" alt="<?= hsc($lot['title']) ?>">
            </div>
            <p class="lot-item__category">Категория: <span><?= hsc($lot['category']) ?></span></p>
            <p class="lot-item__description"><?= hsc($lot['description'] ?? '') ?></p>
        </div>
        <div class="lot-item__right">
            <div class="lot-item__state">
                <div class="lot-item__timer timer <?= (int)$hours < 1 ? 'timer--finishing' : '' ?>">
                    <?= "$hours:$minutes" ?>
                </div>
                <div class="lot-item__cost-state">
                    <div class="lot-item__rate">
                        <span class="lot-item__amount">Текущая цена</span>
                        <span class="lot-item__cost"><?= hsc(formatSum($price)) ?></span>
                    </div>
                    <div class="lot-item__min-cost">
                        Мин. ставка <span><?= hsc(formatSum($min_bet)) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
