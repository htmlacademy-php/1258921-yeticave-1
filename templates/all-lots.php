<?php

declare(strict_types=1);

/**
 * @var array $categories
 * @var array $category
 * @var array $lots
 */
?>
<?= include_template('nav.php', ['categories' => $categories]) ?>
<div class="container">
    <section class="lots">
        <h2>Все лоты в категории <span>«<?= hsc($category['title']) ?>»</span></h2>
        <?php if (!$lots): ?>
            <p>В этой категории пока нет активных лотов</p>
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
