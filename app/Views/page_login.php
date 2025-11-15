<?php $this->layout('layouts/login', ['title' => 'Авторизация']) ?>

<?php $this->start('body') ?>

    <div class="card p-4 border-top-left-radius-0 border-top-right-radius-0">
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= $this->e($success) ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="post">
            <div class="form-group">
                <label class="form-label" for="username">Email</label>
                <input type="email" id="username" name="email" class="form-control" placeholder="Эл. адрес" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-default float-right">Войти</button>
        </form>
    </div>

    <div class="blankpage-footer text-center">
        Нет аккаунта?
        <a href="/register"><strong>Зарегистрироваться</strong></a>
    </div>

<?php $this->end() ?>






