<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class NfcTapResult_rejectReason extends Enum {
    public const INSUFFICIENT_BALANCE = "insufficient_balance";
    public const NO_CUSTOMER = "no_customer";
    public const NO_TARIFF = "no_tariff";
    public const NOT_ALLOWED_HERE = "not_allowed_here";
    public const TAG_BLOCKED = "tag_blocked";
    public const TAG_EXPIRED = "tag_expired";
    public const TAG_NOT_PROVISIONED = "tag_not_provisioned";
    public const TAG_NOT_YET_ACTIVE = "tag_not_yet_active";
    public const WRONG_CREDENTIAL = "wrong_credential";
}
