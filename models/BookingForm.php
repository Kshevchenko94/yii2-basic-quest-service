<?php

namespace app\models;

use DateTimeImmutable;
use yii\base\Model;

class BookingForm extends Model
{
    public ?string $date = null;
    public ?string $time = null;

    public function rules(): array
    {
        return [
            [['date', 'time'], 'required'],
            ['date', 'date', 'format' => 'php:Y-m-d'],
            ['time', 'time', 'format' => 'php:H:m:s'],
            ['date', 'validateFutureDate'],
        ];
    }

    public function validateFutureDate($attribute): void
    {
        $inputDate = DateTimeImmutable::createFromFormat('Y-m-d', $this->$attribute);
        $now = new DateTimeImmutable();

        if ($inputDate < $now) {
            $this->addError($attribute, 'Некорректная дата.');
        }
    }
}
