<?php

declare(strict_types=1);

/**
 * @var array $categories
 * @var array $errors
 * @var array $data
 */

$invalid = fn(string $name): string => isset($errors[$name]) ? 'form__item--invalid' : '';
?>
<?= include_template('nav.php', ['categories' => $categories]) ?>
<form class="form form--add-lot container <?= $errors ? 'form--invalid' : '' ?>" action="add.php" method="post" enctype="multipart/form-data">
    <h2>Добавление лота</h2>
    <div class="form__container-two">
        <div class="form__item <?= $invalid('lot-name') ?>">
            <label for="lot-name">Наименование <sup>*</sup></label>
            <input id="lot-name" type="text" name="lot-name" placeholder="Введите наименование лота" value="<?= hsc($data['lot-name'] ?? '') ?>">
            <span class="form__error"><?= $errors['lot-name'] ?? '' ?></span>
        </div>
        <div class="form__item <?= $invalid('category') ?>">
            <label for="category">Категория <sup>*</sup></label>
            <select id="category" name="category">
                <option value="">Выберите категорию</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int)$category['id'] ?>" <?= (int)($data['category'] ?? 0) === (int)$category['id'] ? 'selected' : '' ?>><?= hsc($category['title']) ?></option>
                <?php endforeach; ?>
            </select>
            <span class="form__error"><?= $errors['category'] ?? '' ?></span>
        </div>
    </div>
    <div class="form__item form__item--wide <?= $invalid('message') ?>">
        <label for="message">Описание <sup>*</sup></label>
        <textarea id="message" name="message" placeholder="Напишите описание лота"><?= hsc($data['message'] ?? '') ?></textarea>
        <span class="form__error"><?= $errors['message'] ?? '' ?></span>
    </div>
    <div class="form__item form__item--file <?= $invalid('lot-img') ?>">
        <label>Изображение <sup>*</sup></label>
        <div class="form__input-file">
            <input class="visually-hidden" type="file" id="lot-img" name="lot-img">
            <label for="lot-img">Добавить</label>
        </div>
        <span class="form__error"><?= $errors['lot-img'] ?? '' ?></span>
    </div>
    <div class="form__container-three">
        <div class="form__item form__item--small <?= $invalid('lot-rate') ?>">
            <label for="lot-rate">Начальная цена <sup>*</sup></label>
            <input id="lot-rate" type="text" name="lot-rate" placeholder="0" value="<?= hsc($data['lot-rate'] ?? '') ?>">
            <span class="form__error"><?= $errors['lot-rate'] ?? '' ?></span>
        </div>
        <div class="form__item form__item--small <?= $invalid('lot-step') ?>">
            <label for="lot-step">Шаг ставки <sup>*</sup></label>
            <input id="lot-step" type="text" name="lot-step" placeholder="0" value="<?= hsc($data['lot-step'] ?? '') ?>">
            <span class="form__error"><?= $errors['lot-step'] ?? '' ?></span>
        </div>
        <div class="form__item <?= $invalid('lot-date') ?>">
            <label for="lot-date">Дата окончания торгов <sup>*</sup></label>
            <input id="lot-date" type="date" name="lot-date" value="<?= hsc($data['lot-date'] ?? '') ?>">
            <span class="form__error"><?= $errors['lot-date'] ?? '' ?></span>
        </div>
    </div>
    <span class="form__error form__error--bottom">Пожалуйста, исправьте ошибки в форме.</span>
    <button type="submit" class="button">Добавить лот</button>
</form>
