<?php

namespace Tillor\Generated\Orgs\Item\Invoices;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const ID = "id";
    public const DISPLAY_ID = "displayId";
    public const STATUS = "status";
    public const TYPE = "type";
    public const PAYMENT_STATUS = "paymentStatus";
    public const INVOICE_DATE = "invoiceDate";
    public const DUE_DATE = "dueDate";
    public const PAID_DATE = "paidDate";
    public const AMOUNT_SUBTOTAL = "amountSubtotal";
    public const AMOUNT_TAX = "amountTax";
    public const AMOUNT_PAID = "amountPaid";
    public const AMOUNT_TOTAL = "amountTotal";
    public const AMOUNT_OUTSTANDING = "amountOutstanding";
    public const NOTE = "note";
    public const INTERNAL_NOTE = "internalNote";
    public const CURRENCY = "currency";
    public const CREATED_AT = "createdAt";
    public const UPDATED_AT = "updatedAt";
    public const CUSTOMER_ID = "customerId";
    public const STRUCTURED_COMMUNICATION = "structuredCommunication";
    public const ORIGINAL_DISPLAY_ID = "originalDisplayId";
    public const REVERSED_FROM_INVOICE_ID = "reversedFromInvoiceId";
    public const BOOKED_BY_ID = "bookedById";
    public const MANDATE_ID = "mandateId";
    public const MANDATE_COLLECTION_SCHEDULED_AT = "mandateCollectionScheduledAt";
    public const EXCLUDE_FROM_AUTOMATED_REMINDERS = "excludeFromAutomatedReminders";
    public const EXCLUDE_FROM_AUTOMATED_REMINDERS_UNTIL = "excludeFromAutomatedRemindersUntil";
    public const PEPPOL_PROVIDER = "peppolProvider";
    public const PEPPOL_DOCUMENT_ID = "peppolDocumentId";
    public const PEPPOL_UBL_FOLDER = "peppolUblFolder";
    public const PEPPOL_UBL_KEY = "peppolUblKey";
}
