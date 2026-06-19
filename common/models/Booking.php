<?php

namespace common\models;

use yii\base\Model;

class Booking extends Model
{
    public const PRICING_WHOLESALE = 'wholesale';
    public const PRICING_RETAIL = 'retail';
    public const PAYMENT_PAID = 'paid';

    public $id;
    public $pricing_type;
    public $service_id;
    public $time_slot_id;
    public $appointment_date;
    public $appointment_time;
    public $customer_name;
    public $phone;
    public $email;
    public $vehicle;
    public $service_preference;
    public $damage_type;
    public $notes;
    public $price;
    public $service_type;
    public $payment_status;

    public static function pricingOptions(): array
    {
        return [
            self::PRICING_WHOLESALE => 'Trade',
            self::PRICING_RETAIL => 'Retail',
        ];
    }

    public static function priceForPricingType(string $pricingType): int
    {
        return $pricingType === self::PRICING_RETAIL ? 110 : 77;
    }

    public function getPricingLabel(): string
    {
        return self::pricingOptions()[$this->pricing_type] ?? 'Trade';
    }
}
