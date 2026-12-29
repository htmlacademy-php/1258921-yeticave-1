<?php

declare(strict_types=1);

/**
 * @var array $lot
 * @var array $categories
 * @var array $bets
 * @var bool $is_auth
 * @var bool $canBet
 */

$price = (int)($lot['price'] ?? $lot['start_price']);
$min_bet = $price + (int)$lot['bid_increment'];
[$hours, $minutes] = get_dt_range($lot['expiration_date']);
?>
<?= include_template('nav.php', ['categories' => $categories]) ?>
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
                <?php if ($canBet): ?>
                    <form class="lot-item__form" action="lot.php?id=<?= (int)$lot['id'] ?>" method="post" autocomplete="off">
                        <p class="lot-item__form-item form__item <?= isset($errors['cost']) ? 'form__item--invalid' : '' ?>">
                            <label for="cost">Ваша ставка</label>
                            <input id="cost" type="text" name="cost" placeholder="<?= $min_bet ?>" value="<?= hsc($cost) ?>">
                            <span class="form__error"><?= $errors['cost'] ?? '' ?></span>
                        </p>
                        <button type="submit" class="button">Сделать ставку</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="history">
            <h3>История ставок (<span><?= count($bets) ?></span>)</h3>
            <table class="history__list">
                <?php foreach ($bets as $bet): ?>
                    <tr class="history__item">
                        <td class="history__name"><?= hsc($bet['name']) ?></td>
                        <td class="history__price"><?= hsc(formatSum((int)$bet['amount'])) ?></td>
                        <td class="history__time"><?= date('d.m.y в H:i', strtotime($bet['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</section>
