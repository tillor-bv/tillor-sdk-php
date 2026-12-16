<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const ID = "id";
    public const NOTIFICATION_TYPE = "notificationType";
    public const NOTIFICATION_NAME = "notificationName";
    public const METADATA = "metadata";
    public const SOURCE = "source";
    public const EXTERNAL_SOURCE = "externalSource";
    public const EXTERNAL_REFERENCE = "externalReference";
    public const CREATED_BY_API_KEY_ID = "createdByApiKeyId";
    public const CREATED_BY_API_KEY_NAME = "createdByApiKeyName";
    public const CUSTOMER_ID = "customerId";
    public const INVOICE_ID = "invoiceId";
    public const PAYMENT_ID = "paymentId";
    public const TRIGGERED_BY_USER_ID = "triggeredByUserId";
    public const RECIPIENT_USER_ID = "recipientUserId";
    public const RECIPIENT_READ_AT = "recipientReadAt";
    public const CREATED_AT = "createdAt";
    public const UPDATED_AT = "updatedAt";
}
