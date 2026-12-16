<?php

namespace Tillor\Generated\Orgs\Item\AccessMethods\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CUSTOMER = "customer";
    public const RESERVATION = "reservation";
    public const LAST_ACCESS_LOG_ENTRY = "lastAccessLogEntry";
    public const ACCESS_LOG_ENTRIES = "accessLogEntries";
    public const OPERATIONS = "operations";
    public const WALLET_PASSES = "walletPasses";
    public const PRINT_QUEUE_JOBS = "printQueueJobs";
    public const VEHICLE_PRESENCES = "vehiclePresences";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
    public const CARD_LABEL = "cardLabel";
}
