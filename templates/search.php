<?php
/**
 * @var array $categories
 * @var array $search
 * @var array $lots
 */
?>
<nav class="nav">
    <ul class="nav__list container">
        <?php foreach ($categories as $category): ?>
            <li class="nav__item"><a href="pages/all-lots.html"><?= hsc($category['title']) ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
<div class="container">
    <section class="lots">
        <h2>Результаты поиска по запросу «<span><?= hsc($search) ?></span>»</h2>
        <?php if (!$lots): ?>
            <p>Ничего не найдено по вашему запросу</p>
        <?php endif; ?>
        <ul class="lots__list">
            <?php foreach ($lots as $lot): ?>
                <?php [$hours, $minutes] = get_dt_range($lot['expiration_date']); ?>
                <li class="lots__item lot">
                    <div class="lot__image">
                        <img src="<?= hsc($lot['image_src'] ?? '') ?>" width="350" height="260" alt="">
                    </div>
                    <div class="lot__info">
                        <span class="lot__category"><?= hsc($lot['category']) ?></span>
                        <h3 class="lot__title"><a class="text-link" href="lot.php?id=<?= (int)$lot['id'] ?>"><?= hsc($lot['title']) ?></a></h3>
                        <div class="lot__state">
                            <div class="lot__rate">
                                <span class="lot__amount">Стартовая цена</span>
                                <span class="lot__cost"><?= hsc(formatSum((int)$lot['start_price'])) ?></span>
                            </div>
                            <div class="lot__timer timer <?= (int)$hours < 1 ? 'timer--finishing' : '' ?>"><?= "$hours:$minutes" ?></div>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
