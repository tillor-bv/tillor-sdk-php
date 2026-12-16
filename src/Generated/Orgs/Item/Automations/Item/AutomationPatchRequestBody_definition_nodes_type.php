<?php

namespace Tillor\Generated\Orgs\Item\Automations\Item;

use Microsoft\Kiota\Abstractions\Enum;

class AutomationPatchRequestBody_definition_nodes_type extends Enum {
    public const TRIGGER = "trigger";
    public const CONDITION = "condition";
    public const SWITCH = "switch";
    public const DELAY = "delay";
    public const OPENING_HOURS = "openingHours";
    public const WAIT_UNTIL_OPEN = "waitUntilOpen";
    public const WAIT_UNTIL_CLOSED = "waitUntilClosed";
    public const THROTTLE = "throttle";
    public const RECORD_LOOKUP = "recordLookup";
    public const RECORDS_FIND = "recordsFind";
    public const MAP_VARIABLES = "mapVariables";
    public const RUN_CODE = "runCode";
    public const LIST_FILTER = "listFilter";
    public const FOR_EACH = "forEach";
    public const WAIT_UNTIL = "waitUntil";
    public const WAIT_FOR_EVENT = "waitForEvent";
    public const APPROVAL = "approval";
    public const TASK_CREATE = "taskCreate";
    public const TASK_SET_STATUS = "taskSetStatus";
    public const TASK_FIND = "taskFind";
    public const TASK_SET_PRIORITY = "taskSetPriority";
    public const TASK_UPDATE = "taskUpdate";
    public const TASK_DELETE = "taskDelete";
    public const DOCUMENT_FIND = "documentFind";
    public const DOCUMENT_UPDATE = "documentUpdate";
    public const DOCUMENT_PRINT = "documentPrint";
    public const PDF_URL_PRINT = "pdfUrlPrint";
    public const CUSTOMER_MESSAGE_SEND = "customerMessageSend";
    public const STAFF_NOTIFY = "staffNotify";
    public const COMMENT_CREATE = "commentCreate";
    public const INBOX_REPLY = "inboxReply";
    public const INBOX_TAG = "inboxTag";
    public const CUSTOMER_UPDATE = "customerUpdate";
    public const CUSTOM_FIELD_SET = "customFieldSet";
    public const RESERVATION_SET_STATUS = "reservationSetStatus";
    public const BOOKING_PROMO_CODE_CREATE = "bookingPromoCodeCreate";
    public const BANK_ACCOUNT_TRANSACTIONS_SYNC = "bankAccountTransactionsSync";
    public const INVOICE_REMINDER_SEND = "invoiceReminderSend";
    public const INVOICE_REMINDER_EXCLUDE = "invoiceReminderExclude";
    public const CUSTOMER_REMINDER_EXCLUDE = "customerReminderExclude";
    public const INVOICE_SEND = "invoiceSend";
    public const INVOICE_BOOK = "invoiceBook";
    public const INVOICE_PRINT = "invoicePrint";
    public const PAYMENT_LINK_CREATE = "paymentLinkCreate";
    public const MANDATE_REQUEST = "mandateRequest";
    public const MANDATE_COLLECT = "mandateCollect";
    public const CONSUMPTION_INVOICE = "consumptionInvoice";
    public const OCCUPATION_EXTEND_INVOICE = "occupationExtendInvoice";
    public const ACCESS_METHOD_CREATE = "accessMethodCreate";
    public const ACCESS_METHOD_UPDATE = "accessMethodUpdate";
    public const ACCESS_METHOD_SEND_QR = "accessMethodSendQr";
    public const ACCESS_POINT_CONTROL = "accessPointControl";
    public const METER_SWITCH = "meterSwitch";
    public const NFC_TAG_UPDATE = "nfcTagUpdate";
    public const DEVICE_COMMAND = "deviceCommand";
    public const DEVICE_DISPLAY = "deviceDisplay";
    public const DEVICE_SLIDESHOW = "deviceSlideshow";
    public const CONTROLLER_RELAY = "controllerRelay";
    public const CONTROLLER_COMMAND = "controllerCommand";
    public const WEBHOOK_SEND = "webhookSend";
    public const HTTP_REQUEST = "httpRequest";
}
