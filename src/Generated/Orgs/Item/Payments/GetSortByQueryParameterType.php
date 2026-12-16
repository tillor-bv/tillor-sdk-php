<?php

namespace Tillor\Generated\Orgs\Item\Payments;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const ID = "id";
    public const AMOUNT = "amount";
    public const AMOUNT_REFUNDED = "amountRefunded";
    public const AMOUNT_REMAINING = "amountRemaining";
    public const CURRENCY = "currency";
    public const DESCRIPTION = "description";
    public const REFERENCE = "reference";
    public const CREATED_AT = "createdAt";
    public const UPDATED_AT = "updatedAt";
    public const EXPIRES_AT = "expiresAt";
    public const PAID_AT = "paidAt";
    public const DELAY_UNTIL = "delayUntil";
    public const ERROR_MESSAGE = "errorMessage";
    public const ERROR_MESSAGE_TRANSLATION_KEY = "errorMessageTranslationKey";
    public const STATUS = "status";
    public const METHOD = "method";
    public const CHANNEL = "channel";
    public const PROVIDER = "provider";
    public const CHANNEL_INFO = "channelInfo";
    public const ACCOUNTING_SOFTWARE_PROVIDER = "accountingSoftwareProvider";
    public const ACCOUNTING_SOFTWARE_METADATA = "accountingSoftwareMetadata";
    public const CREATED_BY_ID = "createdById";
    public const INVOICE_ID = "invoiceId";
    public const CUSTOMER_ID = "customerId";
    public const MANDATE_ID = "mandateId";
    public const PAYMENT_REPORT_ID = "paymentReportId";
    public const PAYMENT_GROUP_ID = "paymentGroupId";
}
