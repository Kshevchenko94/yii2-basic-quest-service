<?php

namespace app\services\booking;

use app\enums\slot\OrderStateEnum;
use app\exceptions\ConflictException;
use app\exceptions\ValidationException;
use app\models\Quest;
use app\models\QuestSlots;
use app\models\User;
use app\services\interfaces\booking\BookingServiceInterface;
use app\dto\booking\BookingDTO;
use DateMalformedStringException;
use DateTimeImmutable;
use Yii;
use yii\db\Exception;

class BookingService implements BookingServiceInterface
{
    /**
     * @param BookingDTO $bookingDTO
     * @return QuestSlots
     * @throws ConflictException
     * @throws DateMalformedStringException
     * @throws Exception
     * @throws ValidationException
     */
    public function createBooking(BookingDTO $bookingDTO): QuestSlots
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $quest = Quest::findOne($bookingDTO->questId);
            if (!$quest) {
                throw new ValidationException(['quest' => 'Квест не найден']);
            }

            // Проверяем, что пользователь не занят в это время
            $this->validateUserAvailability($bookingDTO->user, $bookingDTO->date, $bookingDTO->time, $quest->quest_duration);

            // Проверяем, что квест работает в это время
            $this->validateQuestSchedule($quest, $bookingDTO->date, $bookingDTO->time);

            // Ищем свободный слот
            $slot = QuestSlots::find()
                ->where(['quest_id' => $quest->id])
                ->andWhere(['date' => $bookingDTO->date])
                ->andWhere(['time' => $bookingDTO->time])
                ->one();

            if ($slot && $slot->user_id !== null) {
                throw new ConflictException('Слот уже занят');
            }

            if (!$slot) {
                // Создаем новый слот если его нет
                $slot = new QuestSlots();
                $slot->quest_id = $bookingDTO->questId;
                $slot->date = $bookingDTO->date;
                $slot->time = $bookingDTO->time;
            }

            $slot->user_id = $bookingDTO->user->id;
            $slot->order_state = OrderStateEnum::PAID->value;

            if (!$slot->save()) {
                throw new ValidationException($slot->getErrors());
            }

            $transaction->commit();
            return $slot;
        } catch (\Exception $e) {
            $transaction->rollback();
            throw $e;
        }
    }

    /**
     * @param User $user
     * @param string $date
     * @param string $time
     * @param int $duration
     * @return void
     * @throws ConflictException
     * @throws DateMalformedStringException
     */
    private function validateUserAvailability(User $user, string $date, string $time, int $duration): void
    {
        $newStart = new DateTimeImmutable($date . ' ' . $time);
        $newEnd = clone $newStart;
        $newEnd = $newEnd->modify('+' . $duration . ' minutes');

        $existingBookings = QuestSlots::find()
            ->joinWith('quest')
            ->where(['quest_slots.user_id' => $user->id])
            ->andWhere(['quest_slots.date' => $date])
            ->andWhere(['<>', 'quest_slots.order_state', 'cancelled'])
            ->all();

        foreach ($existingBookings as $booking) {
            $existingStart = new DateTimeImmutable($booking->date . ' ' . $booking->time);
            $existingEnd = clone $existingStart;
            $existingEnd->modify('+' . $booking->quest->quest_duration . ' minutes');

            if ($newStart < $existingEnd && $existingStart < $newEnd) {
                throw new ConflictException('Вы уже заняты на другом квесте в это время');
            }
        }
    }

    /**
     * @param Quest $quest
     * @param string $date
     * @param string $time
     * @return void
     * @throws DateMalformedStringException
     * @throws ValidationException
     */
    private function validateQuestSchedule(Quest $quest, string $date, string $time): void
    {
        $timeObj = new DateTimeImmutable($date . ' ' . $time);
        $workStart = new DateTimeImmutable($date . ' ' . $quest->work_hours_from);
        $workEnd = new DateTimeImmutable($date . ' ' . $quest->work_hours_to);

        // Обработка ночных расписаний
        if ($quest->is_night_schedule && $workEnd < $workStart) {
            $workEnd = $workEnd->modify('+1 day');

            // Если время бронирования после полуночи, но до окончания работы
            if ($timeObj < $workStart) {
                $timeObj = $timeObj->modify('+1 day');
            }
        }
        if ($timeObj < $workStart || $timeObj >= $workEnd) {
            throw new ValidationException('Квест не работает в это время');
        }
    }

    /**
     * @param User $user
     * @return array|null
     */
    public function getUserBookings(User $user): ?array
    {
        return QuestSlots::find()
            ->joinWith(['quest', 'user'])
            ->where(['quest_slots.user_id' => $user->id])
            ->andWhere(['>', 'quest_slots.date', date('Y-m-d', strtotime('-30 days'))])
            ->orderBy(['quest_slots.date' => SORT_ASC, 'quest_slots.time' => SORT_ASC])
            ->all();
    }

    /**
     * @param User $user
     * @param int $slotId
     * @return bool
     * @throws Exception
     * @throws \Exception
     */
    public function cancelBooking(User $user, int $slotId): bool
    {
        $slot = QuestSlots::findOne($slotId);

        if (!$slot || $slot->user_id !== $user->id) {
            throw new \Exception('Бронирование не найдено или доступ запрещен');
        }

        if ($slot->order_state === 'cancelled') {
            throw new \Exception('Бронирование уже отменено');
        }

        $slot->order_state = OrderStateEnum::CANCELLED->value;
        $slot->user_id = null;

        return $slot->save();
    }
}
