<?php

namespace Tillor\Generated\Orgs\Item\Customers\OutstandingConsumption;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const TOTAL_OUTSTANDING_AMOUNT = "totalOutstandingAmount";
    public const LAST_UTILITY_INVOICE_DATE = "lastUtilityInvoiceDate";
    public const CUSTOMER = "customer";
    public const AUTO_BILL_ENABLED = "autoBillEnabled";
}
