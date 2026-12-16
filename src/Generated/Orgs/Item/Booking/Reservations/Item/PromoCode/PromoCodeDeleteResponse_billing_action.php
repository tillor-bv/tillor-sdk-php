<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\PromoCode;

use Microsoft\Kiota\Abstractions\Enum;

class PromoCodeDeleteResponse_billing_action extends Enum {
    public const NONE = "none";
    public const DEBIT = "debit";
    public const CREDIT = "credit";
    public const UPDATE_DRAFT = "updateDraft";
}
