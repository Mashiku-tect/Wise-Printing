<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ResendVerificationEmailForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Resend Verification | Wise Printing';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-resend-verification-email">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-xl-4 col-lg-5 col-md-6 col-sm-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white text-center py-4">
                    <h2 class="fw-bold mb-1"><i class="bi bi-envelope-check"></i> Resend Verification</h2>
                    <p class="mb-0">Get your account verification email</p>
                </div>
                <div class="card-body p-4 p-sm-5">
                    <?php $form = ActiveForm::begin([
                        'id' => 'resend-verification-email-form',
                        'fieldConfig' => [
                            'options' => ['class' => 'mb-4'],
                            'inputOptions' => ['class' => 'form-control form-control-lg'],
                            'labelOptions' => ['class' => 'form-label fw-bold'],
                            'errorOptions' => ['class' => 'invalid-feedback d-block']
                        ],
                    ]); ?>

                    <div class="mb-4 text-center">
                        <p>Enter your email address to receive a new verification link.</p>
                    </div>

                    <?= $form->field($model, 'email', [
                        'inputTemplate' => '<div class="input-group"><span class="input-group-text bg-light"><i class="bi bi-envelope-at-fill"></i></span>{input}</div>'
                    ])->textInput([
                        'autofocus' => true,
                        'placeholder' => 'your@email.com'
                    ]) ?>

                    <div class="d-grid gap-2 mt-4">
                        <?= Html::submitButton('Resend Verification Email', [
                            'class' => 'btn btn-primary btn-lg py-3 fw-bold',
                            'name' => 'send-button'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-center mt-4">
                        <p class="mb-2">Already verified your account?</p>
                        <?= Html::a('Sign in to your account', ['site/login'], [
                            'class' => 'fw-bold text-decoration-none'
                        ]) ?>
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
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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