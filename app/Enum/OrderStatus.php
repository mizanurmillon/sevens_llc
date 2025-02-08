<?php

namespace App\Enum;

use Rexlabs\Enum\Enum;

class OrderStatus extends Enum
{
    const PENDING = 'pending';
    const PAID = 'paid';
    const CONFIRMED = 'confirmed';
    const PROCESSING = 'processing';
    const SHIPPED = 'shipped';
    const DELIVERED = 'delivered';
    const CANCELED = 'canceled';
    
    public static function map() : array
    {
        return [
            self::PENDING    => 'blue',
            self::PAID       => 'green',
            self::CONFIRMED  => 'blue',
            self::PROCESSING => 'sky',
            self::SHIPPED    => 'orange',
            self::DELIVERED  => 'green',
            self::CANCELED   => 'red',
        ];
    }
}
