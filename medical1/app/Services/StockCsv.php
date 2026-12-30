<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class StockCsv
{
    public const COLUMNS = ['name', 'manufacturer', 'batch', 'expiry', 'quantity', 'ptr', 'ptc'];

    private const MAX_ROWS = 20000;

    /** Parse the whole file first, so a bad row never leaves half a stock list behind. */
    public function parse(string $path): array
    {
        $handle = fopen($path, 'r');
        $header = array_map(
            fn ($h) => strtolower(trim((string) $h, " \t\n\r\0\x0B\xEF\xBB\xBF")),
            fgetcsv($handle, null, ',', '"', '') ?: []
        );

        if (! in_array('name', $header) || ! in_array('quantity', $header)) {
            fclose($handle);
            $this->fail(['The first row must have at least the columns "name" and "quantity".']);
        }

        $rows = [];
        $errors = [];
        $line = 1;

        while (($cells = fgetcsv($handle, null, ',', '"', '')) !== false) {
            $line++;
            if (trim(implode('', $cells)) === '') {
                continue;
            }

            $data = [];
            foreach (self::COLUMNS as $column) {
                $i = array_search($column, $header);
                $value = $i === false ? '' : trim((string) ($cells[$i] ?? ''));
                // Excel on Windows often saves CSV as Windows-1252.
                if (! mb_check_encoding($value, 'UTF-8')) {
                    $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
                }
                $data[$column] = $value === '' ? null : $value;
            }

            if ($data['name'] === null || mb_strlen($data['name']) > 255) {
                $errors[] = "Row $line: name is missing or too long.";
            }
            if (! ctype_digit((string) $data['quantity']) || strlen($data['quantity']) > 9) {
                $errors[] = "Row $line: quantity must be a whole number.";
            }
            foreach (['ptr', 'ptc'] as $price) {
                if ($data[$price] !== null && (! is_numeric($data[$price]) || $data[$price] < 0)) {
                    $errors[] = "Row $line: $price must be a number.";
                }
            }
            if ($data['expiry'] !== null) {
                $date = $this->date($data['expiry']);
                if (! $date) {
                    $errors[] = "Row $line: expiry must look like 2027-08-31, 31-08-2027 or 08/2027.";
                }
                $data['expiry'] = $date;
            }

            $rows[] = $data;

            if (count($errors) >= 10 || count($rows) > self::MAX_ROWS) {
                break;
            }
        }
        fclose($handle);

        if (count($rows) > self::MAX_ROWS) {
            $errors[] = 'The file has more than '.self::MAX_ROWS.' rows.';
        }
        if (! $rows) {
            $errors[] = 'The file has no stock rows.';
        }
        if ($errors) {
            $this->fail($errors);
        }

        return $rows;
    }

    private function date(string $value): ?string
    {
        // Month/year, as printed on medicine packs: valid to the end of that month.
        if (preg_match('#^(\d{1,2})[/-](\d{4})$#', $value, $m)) {
            return $m[1] >= 1 && $m[1] <= 12
                ? Carbon::create((int) $m[2], (int) $m[1])->endOfMonth()->toDateString()
                : null;
        }
        if (preg_match('#^(\d{4})-(\d{1,2})-(\d{1,2})$#', $value, $m)) {
            [, $y, $month, $d] = $m;
        } elseif (preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$#', $value, $m)) {
            [, $d, $month, $y] = $m;
        } else {
            return null;
        }

        return checkdate((int) $month, (int) $d, (int) $y)
            ? sprintf('%04d-%02d-%02d', $y, $month, $d)
            : null;
    }

    private function fail(array $errors): never
    {
        throw ValidationException::withMessages(['file' => $errors]);
    }
}
