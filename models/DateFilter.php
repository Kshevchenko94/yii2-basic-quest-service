<?php

namespace app\models;

use DateTimeImmutable;
use yii\base\Model;

class DateFilter extends Model
{
    public ?string $date = null;

    public function rules(): array
    {
        return [
            // Обязательное поле
            ['date', 'required'],
            ['date', 'date', 'format' => 'php:Y-m-d'],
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
