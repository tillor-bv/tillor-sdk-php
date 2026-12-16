<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const PAYMENTS = "payments";
    public const BANK_ACCOUNT_TRANSACTIONS = "bankAccountTransactions";
    public const EVENT_LOGS = "eventLogs";
    public const COMMENTS = "comments";
    public const PRINT_QUEUE_JOBS = "printQueueJobs";
}
