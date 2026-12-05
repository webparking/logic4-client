<?php

declare(strict_types=1);

namespace Webparking\Logic4Client\Data\V30;

class EconomicOperatorConfigLineResult
{
    public function __construct(
        public int $typeId,
        public int $creditorId,
        public bool $showOnWebsite,
    ) {
    }

    /** @param array<mixed> $data */
    public static function make(array $data): self
    {
        return new self(
            typeId: $data['TypeId'] ?? 0,
            creditorId: $data['CreditorId'] ?? 0,
            showOnWebsite: $data['ShowOnWebsite'] ?? false,
        );
    }
}
