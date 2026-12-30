<?php

namespace App\Services;

/** Opening hours are stored as one line of text, always written the same way. */
class OpeningHours
{
    /** Times are "HH:MM" on a 24 hour clock. The same time twice means open day and night. */
    public static function format(string $open, string $close): string
    {
        $show = fn (string $time) => date('g:i A', strtotime($time));

        return $open === $close ? 'Open 24 hours' : $show($open).' to '.$show($close);
    }

    /** Fills the form from saved text; text written another way gives empty boxes. */
    public static function parse(?string $text): array
    {
        $empty = ['open' => '', 'close' => ''];
        $time = '(\d{1,2}(?::\d{2})?\s*[AP]M)';
        if (! preg_match('/^(?:Open 24 hours|'.$time.' to '.$time.')(?:, .+)?$/i', trim((string) $text), $m)) {
            return $empty;
        }
        $clock = fn (string $t) => $t === '' ? '00:00' : date('H:i', strtotime($t));

        return ['open' => $clock($m[1] ?? ''), 'close' => $clock($m[2] ?? '')];
    }
}
