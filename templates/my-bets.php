<?php

/**
 * @var array $categories
 * @var array $bets
 */
?>

<?= include_template('nav.php', ['categories' => $categories]) ?>
<section class="rates container">
    <h2>Мои ставки</h2>
    <table class="rates__list">
        <?php foreach ($bets as $bet): ?>
            <?php
            $ended = strtotime($bet['expiration_date']) <= time();
            [$hours, $minutes] = get_dt_range($bet['expiration_date']);
            ?>
            <tr class="rates__item <?= $bet['is_win'] ? 'rates__item--win' : ($ended ? 'rates__item--end' : '') ?>">
                <td class="rates__info">
                    <div class="rates__img">
                        <img src="<?= hsc($bet['image_src'] ?? '') ?>" width="54" height="40" alt="">
                    </div>
                    <div>
                        <h3 class="rates__title"><a href="lot.php?id=<?= (int)$bet['lot_id'] ?>"><?= hsc($bet['title']) ?></a></h3>
                        <?php if ($bet['is_win']): ?>
                            <p><?= hsc(json_decode($bet['contacts'] ?? '""') ?? '') ?></p>
                        <?php endif; ?>
                    </div>
                </td>
                <td class="rates__category"><?= hsc($bet['category']) ?></td>
                <td class="rates__timer">
                    <?php if ($bet['is_win']): ?>
                        <div class="timer timer--win">Ставка выиграла</div>
                    <?php elseif ($ended): ?>
                        <div class="timer timer--end">Торги окончены</div>
                    <?php else: ?>
                        <div class="timer <?= (int)$hours < 1 ? 'timer--finishing' : '' ?>"><?= "$hours:$minutes" ?></div>
                    <?php endif; ?>
                </td>
                <td class="rates__price"><?= hsc(formatSum((int)$bet['amount'])) ?></td>
                <td class="rates__time"><?= date('d.m.y в H:i', strtotime($bet['created_at'])) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
