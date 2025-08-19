<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "deal".
 *
 * @property int $id
 * @property string $name
 * @property int|null $amount
 */
class Deal extends \yii\db\ActiveRecord
{
    public $contactIds = [];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'deal';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['amount'], 'integer'],
            [['name'], 'string', 'max' => 255],
            ['contactIds', 'each', 'rule' => ['integer']],
            ['contactIds', 'default', 'value' => []],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'amount' => 'Amount',
        ];
    }

    public function getContacts()
    {
        return $this->hasMany(Contact::class, ['id' => 'contact_id'])
            ->viaTable('deal_contact', ['deal_id' => 'id']);
    }

    public function afterFind()
    {
        $this->contactIds = $this->getContacts()->select('id')->column();
        parent::afterFind();
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        $this->syncContacts();
    }

    private function syncContacts(): void
    {
        $ids = array_values(array_unique(array_map('intval', (array)$this->contactIds)));
        Yii::$app->db->createCommand()->delete('deal_contact', ['deal_id' => $this->id])->execute();
        if ($ids) {
            $rows = [];
            foreach ($ids as $cid) {
                $rows[] = [$this->id, $cid];
            }
            Yii::$app->db->createCommand()->batchInsert('deal_contact', ['deal_id', 'contact_id'], $rows)->execute();
        }
    }
}
