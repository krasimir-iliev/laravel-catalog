<?php

namespace App\Traits;

use DateTimeInterface;

trait SerializeDate
{
    /**
     * Prepare a date for array / JSON serialization.
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        $dateFormat = config('app.date_format', 'Y-m-d');
        $timeFormat = config('app.time_format', 'H:i:s');

        return $date->format("$dateFormat $timeFormat");
    }
}
