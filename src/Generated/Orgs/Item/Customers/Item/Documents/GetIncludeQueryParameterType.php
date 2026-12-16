<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Documents;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CUSTOMER = "customer";
    public const MANDATE_AGREEMENT = "mandateAgreement";
    public const SIGNATURE_REQUEST_SOURCES = "signatureRequestSources";
    public const SIGNATURE_REQUEST_SIGNED = "signatureRequestSigned";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
    public const PRINT_QUEUE_JOBS = "printQueueJobs";
}
