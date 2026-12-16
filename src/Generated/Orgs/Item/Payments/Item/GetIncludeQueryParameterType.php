<?php

namespace Tillor\Generated\Orgs\Item\Payments\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CREATED_BY = "createdBy";
    public const INVOICE = "invoice";
    public const CUSTOMER = "customer";
    public const STATUS_CHANGES = "statusChanges";
    public const SETUP_MANDATE = "setupMandate";
    public const MANDATE = "mandate";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
    public const NOTIFICATION_DELIVERIES = "notificationDeliveries";
    public const COMMENTS = "comments";
    public const PAYMENT_REPORT = "paymentReport";
    public const PAYMENT_GROUP = "paymentGroup";
    public const BANK_ACCOUNT_TRANSACTION = "bankAccountTransaction";
}
