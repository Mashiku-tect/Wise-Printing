<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Create Account | Wise Printing';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-signup">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-xl-4 col-lg-5 col-md-6 col-sm-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white text-center py-4">
                    <h2 class="fw-bold mb-1"><i class="bi bi-person-plus"></i> Create Account</h2>
                    <p class="mb-0">Join Wise Printing today</p>
                </div>
                <div class="card-body p-4 p-sm-5">
                    <?php $form = ActiveForm::begin([
                        'id' => 'form-signup',
                        'fieldConfig' => [
                            'options' => ['class' => 'mb-1'],
                            'inputOptions' => ['class' => 'form-control form-control-lg'],
                            'labelOptions' => ['class' => 'form-label fw-bold'],
                            'errorOptions' => ['class' => 'invalid-feedback d-block']
                        ],
                    ]); ?>

                    <div class="mb-1 text-center">
                        <p class="mb-0">Fill in your details to get started</p>
                    </div>

                    <?= $form->field($model, 'username', [
                        'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>{input}</div>'
                    ])->textInput(['autofocus' => true, 'placeholder' => 'Choose username']) ?>

                    <?= $form->field($model, 'email', [
                        'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-light"><i class="bi bi-envelope-fill"></i></span>{input}</div>'
                    ])->textInput(['placeholder' => 'your@email.com']) ?>

                    <?= $form->field($model, 'password', [
                        'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>{input}</div>'
                    ])->passwordInput(['placeholder' => 'Create password']) ?>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required>
                        <label class="form-check-label small" for="termsCheck">
                            I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                        </label>
                    </div>

                    <div class="d-grid gap-2">
                        <?= Html::submitButton('Sign Up', [
                            'class' => 'btn btn-primary btn-lg py-3 fw-bold',
                            'name' => 'signup-button'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-center mt-4">
                        <p class="mb-0">Already have an account? <?= Html::a('Sign in', ['site/login'], ['class' => 'fw-bold text-decoration-none']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8fafc;
        background-image: linear-gradient(to bottom right, #f9fafb, #f0f4f8);
    }
    .min-vh-100 {
        min-height: 100vh;
    }
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    .card-header {
        border-bottom: none;
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
    }
    .form-control-lg {
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }
    .input-group-text {
        min-width: 45px;
        justify-content: center;
    }
    .btn-primary {
        background-color: #4f46e5;
        border: none;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #4338ca;
        transform: translateY(-2px);
    }
    .form-check-input:checked {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }
    @media (max-width: 576px) {
        .card-body {
            padding: 1.5rem;
        }
        .btn-lg {
            padding: 0.75rem;
        }
    }
</style>