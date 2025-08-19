<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Task 2';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2">
            <h5>Меню</h5>

            <ul class="list-group">
                <li class="list-group-item <?= $menu === 'deals' ? 'active' : '' ?>">
                    <a class="<?= $menu === 'deals' ? 'text-white' : '' ?>"
                        href="<?= Url::to(['site/index', 'menu' => 'deals']) ?>">Сделки</a>
                </li>

                <li class="list-group-item <?= $menu === 'contacts' ? 'active' : '' ?>">
                    <a class="<?= $menu === 'contacts' ? 'text-white' : '' ?>"
                        href="<?= Url::to(['site/index', 'menu' => 'contacts']) ?>">Контакты</a>
                </li>
            </ul>

            <div class="mt-3">
                <?php if ($menu === 'deals') { ?>
                    <?= Html::a('Создать сделку', ['deal/create'], ['class' => 'btn btn-sm btn-primary']) ?>
                <?php } else { ?>
                    <?= Html::a('Создать контакт', ['contact/create'], ['class' => 'btn btn-sm btn-primary']) ?>
                <?php } ?>
            </div>
        </div>

        <div class="col-md-4">
            <h5>Список</h5>

            <div class="list-group">
                <?php if ($menu === 'deals') { ?>
                    <?php foreach ($items as $d) { ?>
                        <a class="list-group-item list-group-item-action <?= $selected && $selected->id === $d->id ? 'active' : '' ?>"
                            href="<?= Url::to(['site/index', 'menu' => 'deals', 'id' => $d->id]) ?>">
                            <strong><?= Html::encode($d->name) ?></strong>

                            <span class="badge bg-secondary float-end">id <?= $d->id ?></span>
                        </a>
                    <?php } ?>
                <?php } else { ?>
                    <?php foreach ($items as $c) { ?>
                        <a class="list-group-item list-group-item-action <?= $selected && $selected->id === $c->id ? 'active' : '' ?>"
                            href="<?= Url::to(['site/index', 'menu' => 'contacts', 'id' => $c->id]) ?>">
                            <strong><?= Html::encode(trim($c->first_name . ' ' . $c->last_name)) ?></strong>

                            <span class="badge bg-secondary float-end">id <?= $c->id ?></span>
                        </a>
                    <?php } ?>
                <?php } ?>

                <?php if (empty($items)) { ?>
                    <div class="list-group-item text-muted">Нет записей</div>
                <?php } ?>
            </div>
        </div>

        <div class="col-md-6">
            <h5>Содержимое</h5>

            <?php if (!$selected) { ?>
                <div class="text-muted">Выберите элемент в списке слева</div>
            <?php } else { ?>
                <?php if ($menu === 'deals') { ?>
                    <table class="table table-sm">
                        <tr>
                            <th style="width:40%">Наименование</th>
                            <td><?= Html::encode($selected->name) ?></td>
                        </tr>

                        <tr>
                            <th>Сумма</th>
                            <td><?= $selected->amount ? number_format($selected->amount, 0, ' ', ' ') : '—' ?></td>
                        </tr>
                    </table>

                    <h6>Контакты</h6>

                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th style="width:50%">id контакта</th>
                                <th>Имя Фамилия</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($selected->contacts as $c) { ?>
                                <tr>
                                    <td>id контакта: <?= $c->id ?></td>
                                    <td><?= Html::encode(trim($c->first_name . ' ' . $c->last_name)) ?></td>
                                </tr>
                            <?php } ?>

                            <?php if (!$selected->contacts) { ?>
                                <tr>
                                    <td colspan="2" class="text-muted">Нет связанных контактов</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <div class="mt-2">
                        <?= Html::a('Редактировать', ['deal/update', 'id' => $selected->id], ['class' => 'btn btn-sm btn-secondary']) ?>

                        <?= Html::a('Удалить', ['deal/delete', 'id' => $selected->id], [
                            'class' => 'btn btn-sm btn-outline-danger',
                            'data' => ['confirm' => 'Удалить сделку?', 'method' => 'post']
                        ]) ?>
                    </div>
                <?php } else { ?>
                    <table class="table table-sm">
                        <tr>
                            <th style="width:40%">Имя</th>
                            <td><?= Html::encode($selected->first_name) ?></td>
                        </tr>

                        <tr>
                            <th>Фамилия</th>
                            <td><?= Html::encode($selected->last_name) ?></td>
                        </tr>
                    </table>

                    <h6>Сделки</h6>

                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th style="width:50%">id сделки</th>
                                <th>Наименование</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($selected->deals as $d) { ?>
                                <tr>
                                    <td>id сделки: <?= $d->id ?></td>
                                    <td><?= Html::encode($d->name) ?></td>
                                </tr>
                            <?php } ?>

                            <?php if (!$selected->deals) { ?>
                                <tr>
                                    <td colspan="2" class="text-muted">Нет связанных сделок</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <div class="mt-2">
                        <?= Html::a('Редактировать', ['contact/update', 'id' => $selected->id], ['class' => 'btn btn-sm btn-secondary']) ?>

                        <?= Html::a('Удалить', ['contact/delete', 'id' => $selected->id], [
                            'class' => 'btn btn-sm btn-outline-danger',
                            'data' => ['confirm' => 'Удалить контакт?', 'method' => 'post']
                        ]) ?>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</div>