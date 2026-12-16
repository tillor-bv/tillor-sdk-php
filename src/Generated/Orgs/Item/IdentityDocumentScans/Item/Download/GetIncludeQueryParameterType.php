<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Download;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CUSTOMER = "customer";
    public const CONTACT = "contact";
    public const MATCHING_CUSTOMER = "matchingCustomer";
    public const PRINT_QUEUE_JOBS = "printQueueJobs";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
}
