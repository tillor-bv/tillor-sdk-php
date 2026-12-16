<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Mandates;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CUSTOMER = "customer";
    public const SETUP_PAYMENT = "setupPayment";
    public const PAYMENTS = "payments";
    public const CUSTOMER_INVOICING_SETTINGS = "customerInvoicingSettings";
    public const INVOICES = "invoices";
    public const AGREEMENT = "agreement";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
}
