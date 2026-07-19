<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\SubTitles;

/**
 * SubTitlesSearch represents the model behind the search form of `common\models\SubTitles`.
 */
class SubTitlesSearch extends SubTitles
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'CB', 'UB'], 'integer'],
            [['cources_subtitle', 'testimonial_sub_title', 'lilo_subtitle', 'lilo_image', 'DOC', 'DOU'], 'safe'],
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
        $query = SubTitles::find();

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

        $query->andFilterWhere(['like', 'cources_subtitle', $this->cources_subtitle])
            ->andFilterWhere(['like', 'testimonial_sub_title', $this->testimonial_sub_title])
            ->andFilterWhere(['like', 'lilo_subtitle', $this->lilo_subtitle])
            ->andFilterWhere(['like', 'lilo_image', $this->lilo_image]);

        return $dataProvider;
    }
}
