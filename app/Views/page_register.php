<?php $this->layout('layouts/register', ['title' => 'Авторизация']) ?>

<?php $this->start('body') ?>
<div class="col-xl-6 ml-auto mr-auto">
    <div class="card p-4 rounded-plus bg-faded">
        <div class="alert alert-danger text-dark" role="alert">
            <strong>Уведомление!</strong> Этот эл. адрес уже занят другим пользователем.
        </div>
        <form id="js-login" novalidate="" action="/register" method="post">
            <div class="form-group">
                <label class="form-label" for="emailverify">Email</label>
                <input type="email" name="email" id="emailverify" class="form-control" placeholder="Эл. адрес" required>
                <div class="invalid-feedback">Заполните поле.</div>
                <div class="help-block">Эл. адрес будет вашим логином при авторизации</div>
            </div>
            <div class="form-group">
                <label class="form-label" for="userpassword">Пароль <br></label>
                <input type="password" name="password" id="userpassword" class="form-control" placeholder="" required>
                <div class="invalid-feedback">Заполните поле.</div>
            </div>

            <div class="row no-gutters">
                <div class="col-md-4 ml-auto text-right">
                    <button id="js-login-btn" type="submit" class="btn btn-block btn-danger btn-lg mt-3">Регистрация</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $this->end() ?>
