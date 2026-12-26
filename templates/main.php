<?php

declare(strict_types=1);

/**
 * @var array<int, array{title: string, code: string}> $categories
 * @var array<int, array{name: string, category: string, price: string, src: string}> $lots
 */
?>

<section class="promo">
    <h2 class="promo__title">Нужен стафф для катки?</h2>
    <p class="promo__text">На нашем интернет-аукционе ты найдёшь самое эксклюзивное сноубордическое и горнолыжное снаряжение.</p>
    <ul class="promo__list">
        <?php foreach ($categories as $category): ?>
            <!-- <li class="promo__item promo__item--boards"> -->
            <li class="promo__item promo__item--<?= hsc($category['code']) ?>">
                <a class="promo__link" href="pages/all-lots.html"><?= hsc($category['title']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<section class="lots">
    <div class="lots__header">
        <h2>Открытые лоты</h2>
    </div>
    <ul class="lots__list">
        <?php foreach ($lots as $lot): ?>
            <li class="lots__item lot">
                <div class="lot__image">
                    <img src="<?= hsc($lot['image_src']) ?>" width="350" height="260" alt="">
                </div>
                <div class="lot__info">
                    <span class="lot__category"><?= hsc($lot['category']) ?></span>
                     <h3 class="lot__title"><a class="text-link" href="lot.php?id=<?= (int)$lot['id'] ?>"><?= hsc($lot['title']) ?></a></h3>
                    <div class="lot__state">
                        <div class="lot__rate">
                            <span class="lot__amount">Стартовая цена</span>
                            <span class="lot__cost"><?= htmlspecialchars(formatSum((int)$lot['start_price'])) ?></span>
                        </div>
                        <?php $result = get_dt_range($lot['expiration_date']); ?>
                        <div class="lot__timer timer <?= (int)$result[0] < 1 ? 'timer--finishing' : '' ?>">
                            <?= "$result[0]:$result[1]" ?>
                        </div>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
