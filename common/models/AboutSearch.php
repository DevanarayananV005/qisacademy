<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\About;

/**
 * AboutSearch represents the model behind the search form of `common\models\About`.
 */
class AboutSearch extends About
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'CB', 'UB'], 'integer'],
            [['sub_title1', 'image1', 'image2', 'title4', 'title4_count', 'description', 'main_title1', 'sub_title2', 'title1', 'title1_count', 'title2', 'title2_count', 'title3', 'title3_count', 'main_title2', 'sub_title3', 'DOC', 'DOU'], 'safe'],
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
        $query = About::find();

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
            'CB' => $this->CB,
            'UB' => $this->UB,
            'DOC' => $this->DOC,
            'DOU' => $this->DOU,
        ]);

        $query->andFilterWhere(['like', 'sub_title1', $this->sub_title1])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'main_title1', $this->main_title1])
            ->andFilterWhere(['like', 'sub_title2', $this->sub_title2])
            ->andFilterWhere(['like', 'image1', $this->image1])
            ->andFilterWhere(['like', 'title1', $this->title1])
            ->andFilterWhere(['like', 'title1_count', $this->title1_count])
            ->andFilterWhere(['like', 'title2', $this->title2])
            ->andFilterWhere(['like', 'title2_count', $this->title2_count])
            ->andFilterWhere(['like', 'title3', $this->title3])
            ->andFilterWhere(['like', 'title3_count', $this->title3_count])
            ->andFilterWhere(['like', 'main_title2', $this->main_title2])
            ->andFilterWhere(['like', 'sub_title3', $this->sub_title3]);

        return $dataProvider;
    }
}
