<?php

namespace EveBuyback\\Services;

use RuntimeException;

class JanicePriceMapper
{
    /**
     * Maps Janice v1/v2 Pricer response objects to requested names and quantities.
     * The price field is configurable because buyback programs differ in their market policy.
     */
    public function normalize(array $payload, array $requestedItems): array
    {
        $rows = array_is_list($payload) ? $payload : ($payload['items'] ?? $payload['result'] ?? []);
        if (!is_array($rows) || $rows === []) {
            throw new RuntimeException('Janice returned no appraisal rows. Verify item names and API response.');
        }

        $mapping = config('buyback.mapping', []);
        $pricePath = $mapping['unit_price'] ?? 'top5AveragePrices.buyPrice5DayMedian';
        $requested = [];
        foreach ($requestedItems as $item) {
            $requested[mb_strtolower(trim($item['name']))] = $item;
        }

        $normalized = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $name = (string) data_get($row, $mapping['item_name'] ?? 'itemType.name', '');
            $key = mb_strtolower(trim($name));
            if ($name === '' || !isset($requested[$key])) {
                continue;
            }

            $unitPrice = data_get($row, $pricePath);
            if (!is_numeric($unitPrice) || (float) $unitPrice < 0) {
                throw new RuntimeException("Janice did not return a valid configured unit price for {$name}.");
            }

            $quantity = (float) $requested[$key]['quantity'];
            $normalized[] = [
                'type_id' => is_numeric(data_get($row, $mapping['type_id'] ?? 'itemType.eid'))
                    ? (int) data_get($row, $mapping['type_id'] ?? 'itemType.eid') : null,
                'name' => $name,
                'quantity' => $quantity,
                'unit_price' => (float) $unitPrice,
                'total_price' => (float) $unitPrice * $quantity,
                'market' => data_get($row, $mapping['market_name'] ?? 'market.name'),
            ];
            unset($requested[$key]);
        }

        if ($requested !== []) {
            $missing = implode(', ', array_column(array_values($requested), 'name'));
            throw new RuntimeException('Janice returned no price for: ' . $missing);
        }

        return $normalized;
    }
}
