<?php
/**
 * @var array $errors
 * @var array $categories
 */

    $invalid = fn(string $name): string => isset($errors[$name]) ? 'form__item--invalid' : '';
?>
<?= include_template('nav.php', ['categories' => $categories]) ?>
<form class="form container <?= $errors ? 'form--invalid' : '' ?>" action="sign-up.php" method="post" autocomplete="off">
    <h2>Регистрация нового аккаунта</h2>
    <div class="form__item <?= $invalid('email') ?>">
        <label for="email">E-mail <sup>*</sup></label>
        <input id="email" type="text" name="email" placeholder="Введите e-mail" value="<?= hsc($data['email'] ?? '') ?>">
        <span class="form__error"><?= $errors['email'] ?? '' ?></span>
    </div>
    <div class="form__item <?= $invalid('password') ?>">
        <label for="password">Пароль <sup>*</sup></label>
        <input id="password" type="password" name="password" placeholder="Введите пароль">
        <span class="form__error"><?= $errors['password'] ?? '' ?></span>
    </div>
    <div class="form__item <?= $invalid('name') ?>">
        <label for="name">Имя <sup>*</sup></label>
        <input id="name" type="text" name="name" placeholder="Введите имя" value="<?= hsc($data['name'] ?? '') ?>">
        <span class="form__error"><?= $errors['name'] ?? '' ?></span>
    </div>
    <div class="form__item <?= $invalid('message') ?>">
        <label for="message">Контактные данные <sup>*</sup></label>
        <textarea id="message" name="message" placeholder="Напишите как с вами связаться"><?= hsc($data['message'] ?? '') ?></textarea>
        <span class="form__error"><?= $errors['message'] ?? '' ?></span>
    </div>
    <span class="form__error form__error--bottom">Пожалуйста, исправьте ошибки в форме.</span>
    <button type="submit" class="button">Зарегистрироваться</button>
    <a class="text-link" href="login.php">Уже есть аккаунт</a>
</form>
