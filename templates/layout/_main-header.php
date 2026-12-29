<?php

declare(strict_types=1);

/**
 * @var int $is_auth
 * @var string $user_name
 */
?>

<header class="main-header">
    <div class="main-header__container container">
        <h1 class="visually-hidden">YetiCave</h1>
        <a class="main-header__logo">
            <img src="../../front/img/logo.svg" width="160" height="39" alt="Логотип компании YetiCave">
        </a>
        <form class="main-header__search" method="get" action="search.php" autocomplete="off">
            <input type="search" name="search" placeholder="Поиск лота" value="<?= hsc((string)filter_input(INPUT_GET, 'search')) ?>">
            <input class="main-header__search-btn" type="submit" name="find" value="Найти">
        </form>
        <a class="main-header__add-lot button" href="pages/add-lot.html">Добавить лот</a>

        <nav class="user-menu">

            <?php if ($is_auth): ?>
                <div class="user-menu__logged">
                    <p><?= $user_name  ?></p>
                    <a href="my-bets.php">Мои ставки</a>
                    <a class="user-menu__logout" href="logout.php">Выход</a>
                </div>
            <?php else: ?>
                <ul class="user-menu__list">
                    <li class="user-menu__item">
                        <a href="sign-up.php">Регистрация</a>
                    </li>
                    <li class="user-menu__item">
                        <a href="login.php">Вход</a>
                    </li>
                </ul>
            <?php endif; ?>

        </nav>
    </div>
</header>
