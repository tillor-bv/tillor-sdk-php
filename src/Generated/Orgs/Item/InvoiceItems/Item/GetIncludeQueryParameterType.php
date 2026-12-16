<?php

namespace Tillor\Generated\Orgs\Item\InvoiceItems\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const INVOICE = "invoice";
    public const PRODUCT = "product";
    public const ACTIONS = "actions";
    public const PARENT_LINE = "parentLine";
    public const CHILD_LINES = "childLines";
    public const RESERVATION = "reservation";
}
