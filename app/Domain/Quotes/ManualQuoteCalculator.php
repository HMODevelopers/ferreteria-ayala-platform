<?php
declare(strict_types=1);

namespace App\Domain\Quotes;

use App\Domain\Pricing\{Decimal, PricingRules};

/** Calculates amounts captured for a single quote without requiring catalog prices. */
final class ManualQuoteCalculator
{
    public function line(string $quantity, string $unitPrice, bool $taxIncluded, ?string $taxRate): array
    {
        $qty = Decimal::parse($quantity, 6, 'La cantidad');
        if ($qty->isZero() || $qty->compare(Decimal::parse('999999999999.999999', 6)) > 0) {
            throw new \InvalidArgumentException('La cantidad está fuera del rango permitido.');
        }
        $price = PricingRules::amount($unitPrice);
        $base = $qty->multiply(Decimal::parse($price, 4))->round(2);
        $rate = $taxIncluded ? null : PricingRules::rate($taxRate ?? '');
        $additionalTax = $rate === null ? Decimal::zero(2) : $base->multiply(Decimal::parse($rate, 4))->divide(Decimal::parse('100', 0), 2);
        return [
            'quantity' => $qty->format(6), 'unit_price' => $price,
            'tax_included' => $taxIncluded, 'tax_rate' => $rate,
            'subtotal' => $base->format(2), 'additional_tax' => $additionalTax->format(2),
            'total' => $base->add($additionalTax)->format(2),
        ];
    }
}
