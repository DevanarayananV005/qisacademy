<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Cources;

/**
 * CourcesSearch represents the model behind the search form of `common\models\Cources`.
 */
class CourcesSearch extends Cources
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'duration', 'lang_and_tool_count', 'CB', 'UB','status','sort_order'], 'integer'],
            [['image', 'icon', 'title', 'description', 'icon2', 'icon3', 'title1', 'title2', 'brochure', 'title3', 'title1_description', 'title3_description', 'DOC', 'DOU'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Cources::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'duration' => $this->duration,
            'lang_and_tool_count' => $this->lang_and_tool_count,
            'CB' => $this->CB,
            'UB' => $this->UB,
            'DOU' => $this->DOU,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ]);

        $query->andFilterWhere(['like', 'image', $this->image])
            ->andFilterWhere(['like', 'icon', $this->icon])
            ->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'icon2', $this->icon2])
            ->andFilterWhere(['like', 'icon3', $this->icon3])
            ->andFilterWhere(['like', 'title1', $this->title1])
            ->andFilterWhere(['like', 'title2', $this->title2])
            ->andFilterWhere(['like', 'title3', $this->title3])
             ->andFilterWhere(['like', 'brochure', $this->brochure])
            ->andFilterWhere(['like', 'title1_description', $this->title1_description])
            ->andFilterWhere(['like', 'title3_description', $this->title3_description])
            ->andFilterWhere(['like', 'DOC', $this->DOC]);

        return $dataProvider;
    }
}
