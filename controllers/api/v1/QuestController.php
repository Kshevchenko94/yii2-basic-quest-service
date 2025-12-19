<?php

namespace app\controllers\api\v1;

use app\controllers\api\v1\base\RestJsonController;
use app\models\Quest;
use yii\data\ArrayDataProvider;
use yii\web\NotFoundHttpException;

class QuestController extends RestJsonController
{
    public function actionList(): ArrayDataProvider
    {
        return new ArrayDataProvider([
            'allModels' => Quest::find()->all(),
            'pagination' => [
                'pageSize' => self::PAGE_SIZE,
            ],
        ]);
    }

    /**
     * @param int $id
     * @return Quest
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): Quest
    {
        $model = Quest::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Квест не найден.');
        }
        return $model;
    }

}
