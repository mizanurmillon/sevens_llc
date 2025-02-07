<?php

namespace App\Enum;

enum Section : string
{
    case HERO_SECTION = 'hero_section';
    case WHY_CHOOSE_US = 'why_choose_us';

    case WORKS_STEP_1 = 'works_step_1';
    case WORKS_STEP_2 = 'works_step_2';
    case WORKS_STEP_3 = 'works_step_3';
    case WORKS_STEP_4 = 'works_step_4';

    case PROCESS_1 = 'process_1';
    case PROCESS_2 = 'process_2';
    case PROCESS_3 = 'PROCESS_3';
    case PROCESS_FINAL = 'PROCESS_FINAL';

    case WHY_CHOOSE_ITEMS = 'WHY_CHOOSE_ITEMS';

    public static function getHome()
    {
        return [
            self::HERO_SECTION->value => ['item' => 1, 'type' => 'first'],
            self::WHY_CHOOSE_US->value => ['item' => 1, 'type' => 'first'],
            self::WORKS_STEP_1->value => ['item' => 1, 'type' => 'first'],
            self::WORKS_STEP_2->value => ['item' => 1, 'type' => 'first'],
            self::WORKS_STEP_3->value => ['item' => 1, 'type' => 'first'],
            self::WORKS_STEP_4->value => ['item' => 1, 'type' => 'first'],
        ];
    }

    public static function getAboutUs()
    {
        return [
            self::WHY_CHOOSE_ITEMS->value => ['item' => 6, 'type' => 'get'],
            self::PROCESS_1->value => ['item' => 1, 'type' => 'first'],
            self::PROCESS_2->value => ['item' => 1, 'type' => 'first'],
            self::PROCESS_3->value => ['item' => 1, 'type' => 'first'],
            self::PROCESS_FINAL->value => ['item' => 1, 'type' => 'first'],
        ];
    }
}
