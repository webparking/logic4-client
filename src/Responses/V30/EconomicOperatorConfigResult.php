<?php

declare(strict_types=1);

namespace Webparking\Logic4Client\Responses\V30;

class EconomicOperatorConfigResult
{
    /**
     * @param array<\Webparking\Logic4Client\Data\V30\EconomicOperatorConfigLineResult> $lines
     * @param array<int>                                                                $productIds
     */
    public function __construct(
        public int $configId,
        public ?string $name,
        public ?array $lines,
        public ?array $productIds,
    ) {
    }

    /** @param array<mixed> $data */
    public static function make(array $data): self
    {
        return new self(
            configId: $data['ConfigId'] ?? 0,
            name: $data['Name'] ?? null,
            lines: array_map(static fn (array $item) => \Webparking\Logic4Client\Data\V30\EconomicOperatorConfigLineResult::make($item), $data['Lines'] ?? []),
            productIds: $data['ProductIds'] ?? null,
        );
    }
}
