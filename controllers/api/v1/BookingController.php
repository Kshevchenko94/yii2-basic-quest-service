<?php

namespace app\controllers\api\v1;

use app\controllers\api\v1\base\RestJsonController;
use app\dto\booking\BookingDTO;
use app\exceptions\ValidationException;
use app\models\BookingForm;
use app\models\QuestSlots;
use app\models\User;
use app\services\interfaces\booking\BookingServiceInterface;
use Yii;
use yii\data\ArrayDataProvider;
use yii\web\UnauthorizedHttpException;

class BookingController extends RestJsonController
{
    private BookingServiceInterface $bookingService;

    public function __construct($id, $module, BookingServiceInterface $bookingService, $config = [])
    {
        parent::__construct($id, $module, $config);
        $this->bookingService = $bookingService;
    }

    /**
     * @throws ValidationException
     * @throws UnauthorizedHttpException
     */
    public function actionReserve(int $id): QuestSlots
    {
        /** @var User $user */
        $user = Yii::$app->user->identity;
        $request = Yii::$app->request;
        $bookingForm = new BookingForm();
        $bookingForm->date = $request->post('date');
        $bookingForm->time = $request->post('time');

        if (!$user) {
            throw new UnauthorizedHttpException('Требуется авторизация');
        }
        if (!$bookingForm->validate()) {
            throw new ValidationException($bookingForm->getErrors());
        }

        return $this->bookingService->createBooking(new BookingDTO(
            $user,
            $id,
            $bookingForm->date,
            $bookingForm->time,
        ));

    }

    /**
     * @return ArrayDataProvider
     */
    public function actionIndex(): ArrayDataProvider
    {
        $bookings = $this->bookingService->getUserBookings(Yii::$app->user->identity);
        return new ArrayDataProvider([
            'allModels' => $bookings,
            'pagination' => [
                'pageSize' => self::PAGE_SIZE,
            ]
        ]);
    }

    /**
     * @param int $id
     * @return array
     * @throws ValidationException
     */
    public function actionCancel(int $id): array
    {
        if (!$id) {
            throw new ValidationException('Не указан id квеста.');
        }

        $booking = $this->bookingService->cancelBooking(Yii::$app->user->identity, $id);
        return [
            'status' => $booking? 'success': 'fail',
        ];
    }
}
