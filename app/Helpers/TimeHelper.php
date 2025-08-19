<?php

namespace App\Helpers;

class TimeHelper
{
    public static function getTimeGreeting(): string
    {
        $hour = now()->hour;
        
        if ($hour < 12) {
            return 'morning';
        } elseif ($hour < 17) {
            return 'afternoon';
        } else {
            return 'evening';
        }
    }
}
