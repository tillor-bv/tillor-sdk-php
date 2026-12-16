<?php

namespace Tillor\Generated\Orgs\Item\Booking\Reservations\Item\InvoiceAdjustment;

use Microsoft\Kiota\Abstractions\Enum;

class InvoiceAdjustmentPostResponse_action extends Enum {
    public const DEBIT = "debit";
    public const CREDIT = "credit";
    public const UPDATE_DRAFT = "updateDraft";
}
