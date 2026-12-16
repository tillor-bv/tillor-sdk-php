<?php

namespace Tillor\Generated\Orgs\Item\Audit\Entries\Item\Integrity;

use Microsoft\Kiota\Abstractions\Enum;

class IntegrityGetResponse_state extends Enum {
    public const BROKEN = "broken";
    public const HISTORY = "history";
    public const NOT_SEALED = "notSealed";
    public const PENDING = "pending";
    public const SEALED = "sealed";
    public const SEALED_LATE = "sealedLate";
}
