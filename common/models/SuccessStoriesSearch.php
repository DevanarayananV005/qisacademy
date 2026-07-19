<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\SuccessStories;

/**
 * SuccessStoriesSearch represents the model behind the search form of `common\models\SuccessStories`.
 */
class SuccessStoriesSearch extends SuccessStories
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'CB', 'UB'], 'integer'],
            [['title', 'thump_image', 'video', 'description', 'DOC', 'DOU'], 'safe'],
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
        $query = SuccessStories::find();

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

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'thump_image', $this->thump_image])
            ->andFilterWhere(['like', 'video', $this->video])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
