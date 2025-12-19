<?php

namespace app\controllers\api\v1;

use app\controllers\api\v1\base\RestJsonController;
use app\exceptions\ValidationException;
use app\models\DateFilter;
use app\services\interfaces\slot\SlotServiceInterface;
use yii\data\ArrayDataProvider;

class SlotController extends RestJsonController
{
    private SlotServiceInterface $slotService;

    public function __construct($id, $module, SlotServiceInterface $slotService, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->slotService = $slotService;
    }

    /**
     * @param int $id
     * @param string $date
     * @return ArrayDataProvider
     * @throws ValidationException
     */
    public function actionView(int $id, string $date): ArrayDataProvider
    {
        $dataFilter = new DateFilter();
        $dataFilter->date = $date;
        if (!$dataFilter->validate()) {
            throw new ValidationException($dataFilter->getErrors());
        }
        $res = $this->slotService->getSlotsByQuestAndDate($id, $date);
        return new ArrayDataProvider([
            'allModels' => $res,
            'pagination' => [
                'pageSize' => self::PAGE_SIZE,
            ],
        ]);
    }

}
