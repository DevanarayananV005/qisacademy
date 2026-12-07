<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * HiringPartnersSearch represents the model behind the search form of `common\models\HiringPartners`.
 */
class HiringPartnersSearch extends HiringPartners
{
    public function rules()
    {
        return [
            [['id', 'marquee_row', 'sort_order', 'status'], 'integer'],
            [['name', 'logo_alt'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = HiringPartners::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['marquee_row' => SORT_ASC, 'sort_order' => SORT_ASC, 'id' => SORT_ASC],
            ],
            'pagination' => ['pageSize' => 30],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'marquee_row' => $this->marquee_row,
            'sort_order' => $this->sort_order,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'logo_alt', $this->logo_alt]);

        return $dataProvider;
    }
}
