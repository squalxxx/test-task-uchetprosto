<?php

use app\models\Contact;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Deal $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="deal-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'amount')->input('number') ?>

    <?= $form->field($model, 'contactIds')->checkboxList(
        ArrayHelper::map(
            Contact::find()->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])->all(),
            'id',
            fn($c) => trim($c->first_name . ' ' . $c->last_name)
        )
    ); ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>