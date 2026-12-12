<?php

namespace EveBuyback\\Services;

use RuntimeException;

class JanicePriceMapper
{
    public function normalize(array $payload): array
    {
        $rows = array_is_list($payload) ? $payload : ($payload['items'] ?? $payload['result'] ?? []);
        if (!is_array($rows) || $rows === []) {
            throw new RuntimeException('Janice returned no appraisal rows. Verify the response schema.');
        }

        $mapping = config('buyback.mapping', []);
        $normalized = [];

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $name = data_get($row, $mapping['item_name'] ?? 'itemType.name');
            $typeId = data_get($row, $mapping['type_id'] ?? 'itemType.eid');
            $market = data_get($row, $mapping['market_name'] ?? 'market.name');
            $unit = data_get($row, $mapping['unit_price'] ?? 'price');
            $quantity = data_get($row, $mapping['quantity'] ?? 'quantity', 1);
            $total = data_get($row, $mapping['total_price'] ?? 'total');

            if (!is_numeric($total) && is_numeric($unit) && is_numeric($quantity)) {
                $total = (float) $unit * (float) $quantity;
            }
            if (!is_numeric($total)) {
                continue;
            }

            $normalized[] = [
                'type_id' => is_numeric($typeId) ? (int) $typeId : null,
                'name' => (string) ($name ?: 'Unknown item'),
                'quantity' => is_numeric($quantity) ? (float) $quantity : 1,
                'unit_price' => is_numeric($unit) ? (float) $unit : null,
                'total_price' => (float) $total,
                'market' => $market ? (string) $market : null,
            ];
        }

        if ($normalized === []) {
            throw new RuntimeException('Could not normalize Janice rows. Verify config/buyback.php mapping.');
        }

        return $normalized;
    }
}
