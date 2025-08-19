<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contact".
 *
 * @property int $id
 * @property string $first_name
 * @property string|null $last_name
 */
class Contact extends \yii\db\ActiveRecord
{
    public $dealIds = [];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contact';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name'], 'required'],
            [['first_name', 'last_name'], 'string', 'max' => 255],
            ['dealIds', 'each', 'rule' => ['integer']],
            ['dealIds', 'default', 'value' => []],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
        ];
    }

    public function getDeals()
    {
        return $this->hasMany(Deal::class, ['id' => 'deal_id'])
            ->viaTable('deal_contact', ['contact_id' => 'id']);
    }

    public function afterFind()
    {
        $this->dealIds = $this->getDeals()->select('id')->column();
        parent::afterFind();
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        $this->syncDeals();
    }

    private function syncDeals(): void
    {
        $ids = array_values(array_unique(array_map('intval', (array)$this->dealIds)));
        Yii::$app->db->createCommand()->delete('deal_contact', ['contact_id' => $this->id])->execute();
        if ($ids) {
            $rows = [];
            foreach ($ids as $did) {
                $rows[] = [$did, $this->id];
            }
            Yii::$app->db->createCommand()->batchInsert('deal_contact', ['deal_id', 'contact_id'], $rows)->execute();
        }
    }
}
