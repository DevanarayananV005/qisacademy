<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Lilo;

/**
 * LiloSearch represents the model behind the search form of `common\models\Lilo`.
 */
class LiloSearch extends Lilo
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'CB', 'UB'], 'integer'],
            [['main_title', 'main_subtitle', 'main_image', 'main_image_alt', 'title1', 'subtitle1', 'icon1', 'icon1_alt', 'title2', 'subtitle2', 'icon2', 'icon2_alt', 'title3', 'subtitle3', 'icon3', 'icon3_alt', 'DOC', 'DOU'], 'safe'],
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
        $query = Lilo::find();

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

        $query->andFilterWhere(['like', 'main_title', $this->main_title])
            ->andFilterWhere(['like', 'main_subtitle', $this->main_subtitle])
            ->andFilterWhere(['like', 'main_image', $this->main_image])
            ->andFilterWhere(['like', 'main_image_alt', $this->main_image_alt])
            ->andFilterWhere(['like', 'title1', $this->title1])
            ->andFilterWhere(['like', 'subtitle1', $this->subtitle1])
            ->andFilterWhere(['like', 'icon1', $this->icon1])
            ->andFilterWhere(['like', 'icon1_alt', $this->icon1_alt])
            ->andFilterWhere(['like', 'title2', $this->title2])
            ->andFilterWhere(['like', 'subtitle2', $this->subtitle2])
            ->andFilterWhere(['like', 'icon2', $this->icon2])
            ->andFilterWhere(['like', 'icon2_alt', $this->icon2_alt])
            ->andFilterWhere(['like', 'title3', $this->title3])
            ->andFilterWhere(['like', 'subtitle3', $this->subtitle3])
            ->andFilterWhere(['like', 'icon3', $this->icon3])
            ->andFilterWhere(['like', 'icon3_alt', $this->icon3_alt]);

        return $dataProvider;
    }
}
