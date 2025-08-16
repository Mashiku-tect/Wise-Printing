<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Wise Printing | Login';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-login">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-lg-4 col-md-6 col-sm-10">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="mb-0"><i class="bi bi-lock"></i> Wise Printing</h2>
                    <p class="mb-0">Sign in to your account</p>
                </div>
                <div class="card-body p-4">
                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'fieldConfig' => [
                            'options' => ['class' => 'mb-3'],
                            'inputOptions' => ['class' => 'form-control'],
                            'labelOptions' => ['class' => 'form-label'],
                            'errorOptions' => ['class' => 'invalid-feedback']
                        ],
                    ]); ?>

                    <?= $form->field($model, 'username', [
                        'inputTemplate' => '<div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span>{input}</div>'
                    ])->textInput(['autofocus' => true, 'placeholder' => 'Username']) ?>

                    <?= $form->field($model, 'password', [
                        'inputTemplate' => '<div class="input-group"><span class="input-group-text"><i class="bi bi-key"></i></span>{input}</div>'
                    ])->passwordInput(['placeholder' => 'Password']) ?>

                    <?= $form->field($model, 'rememberMe')->checkbox([
                        'template' => '<div class="form-check">{input} {label}</div>',
                        'labelOptions' => ['class' => 'form-check-label']
                    ]) ?>

                    <div class="d-grid gap-2">
                        <?= Html::submitButton('Login', [
                            'class' => 'btn btn-primary btn-lg',
                            'name' => 'login-button',
                            'id' => 'login-btn'
                        ]) ?>
                    </div>

                    <div class="text-center mt-3">
                        <?= Html::a('Forgot password?', ['site/request-password-reset'], ['class' => 'text-decoration-none']) ?>
                        <span class="mx-2">|</span>
                        <?= Html::a('Resend verification email', ['site/resend-verification-email'], ['class' => 'text-decoration-none']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
                <div class="card-footer text-center py-3">
                    <p class="mb-0">Don't have an account? <?= Html::a('Sign up', ['site/signup'], ['class' => 'fw-bold text-decoration-none']) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
$('#login-form').on('beforeSubmit', function () {
    let btn = $('#login-btn');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Logging in...');
});
JS;
$this->registerJs($js);
?>

<style>
    body {
        background-color: #f8f9fa;
    }
    .min-vh-100 {
        min-height: 100vh;
    }
    .card {
        border-radius: 10px;
        border: none;
    }
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    .input-group-text {
        background-color: #e9ecef;
    }
    .form-control:focus {
        box-shadow: none;
        border-color: #86b7fe;
    }
    .btn-primary {
        background-color: #0d6efd;
        border: none;
        padding: 0.5rem 1rem;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
    }
    .invalid-feedback {
        display: block;
    }
</style>
