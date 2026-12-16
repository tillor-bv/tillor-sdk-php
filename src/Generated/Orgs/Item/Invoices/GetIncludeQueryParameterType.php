<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CUSTOMER = "customer";
    public const ITEMS = "items";
    public const PAYMENTS = "payments";
    public const PAYMENT_GROUPS = "paymentGroups";
    public const REVERSED_FROM_INVOICE = "reversedFromInvoice";
    public const REVERSAL_INVOICES = "reversalInvoices";
    public const BOOKED_BY = "bookedBy";
    public const MANDATE = "mandate";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
    public const NOTIFICATION_DELIVERIES = "notificationDeliveries";
    public const COMMENTS = "comments";
    public const TASKS = "tasks";
    public const METER_CONSUMPTION_BATCHES = "meterConsumptionBatches";
    public const PRINT_QUEUE_JOBS = "printQueueJobs";
    public const RESERVATIONS = "reservations";
    public const RESERVATION_GROUPS = "reservationGroups";
    public const PAYMENT_INFO = "paymentInfo";
}
