<?php

namespace Tillor\Generated\Orgs\Item\PushNotificationDeliveries\Item\Resend;

use Microsoft\Kiota\Abstractions\Enum;

class ResendPostResponse_outcome extends Enum {
    public const DELIVERED = "delivered";
    public const NO_SUBSCRIPTIONS = "no_subscriptions";
    public const ALL_FAILED = "all_failed";
}
