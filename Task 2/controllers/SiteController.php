<?php

namespace app\controllers;

use app\models\Contact;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\Deal;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex($menu = 'contacts', $id = null)
    {
        $menu = $menu === 'deals' ? 'deals' : 'contacts';

        if ($menu === 'contacts') {
            $items = Contact::find()->orderBy(['id' => SORT_ASC])->all();
            $selected = $id ? Contact::findOne((int)$id) : null;
        } else {
            $items = Deal::find()->orderBy(['id' => SORT_ASC])->all();
            $selected = $id ? Deal::findOne((int)$id) : null;
        }

        return $this->render('index', compact('menu', 'items', 'selected'));
    }
}
