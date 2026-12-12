<?php

namespace EveBuyback\\Services;

class ItemsParser
{
    /**
     * Accepts EVE inventory/contract clipboard rows: item name + optional tab/space quantity.
     * Duplicate rows are combined before they are sent to Janice.
     */
    public function parse(string $input): array
    {
        $items = [];

        foreach (preg_split('/\\R/u', trim($input)) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || preg_match('/^(item(?: type)?|type name)\\s*(?:quantity|qty)?$/i', $line)) {
                continue;
            }

            $name = $line;
            $quantity = 1.0;

            if (preg_match('/^(.+?)\\s+[x×]\\s*([\\d,]+(?:\\.\\d+)?)$/iu', $line, $matches)) {
                $name = trim($matches[1]);
                $quantity = (float) str_replace(',', '', $matches[2]);
            } else {
                $columns = preg_split('/\\t+|\\s{2,}/u', $line);
                if (is_array($columns) && count($columns) >= 2) {
                    $candidate = trim((string) end($columns));
                    if (preg_match('/^[\\d,]+(?:\\.\\d+)?$/', $candidate)) {
                        $quantity = (float) str_replace(',', '', $candidate);
                        array_pop($columns);
                        $name = trim(implode(' ', $columns));
                    }
                }
            }

            if ($name === '' || $quantity <= 0) {
                continue;
            }

            $key = mb_strtolower(preg_replace('/\\s+/u', ' ', $name));
            if (!isset($items[$key])) {
                $items[$key] = ['name' => $name, 'quantity' => 0.0];
            }
            $items[$key]['quantity'] += $quantity;
        }

        return array_values($items);
    }

    public function toJaniceInput(array $items): string
    {
        return implode("\n", array_column($items, 'name'));
    }
}
