<?php

namespace Tillor\Generated\Orgs\Item\Notifications\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CUSTOMER = "customer";
    public const INVOICE = "invoice";
    public const PAYMENT = "payment";
    public const TRIGGERED_BY_USER = "triggeredByUser";
    public const EMAIL_DELIVERIES = "emailDeliveries";
    public const SMS_DELIVERIES = "smsDeliveries";
    public const POST_DELIVERIES = "postDeliveries";
    public const WHATSAPP_DELIVERIES = "whatsappDeliveries";
    public const PUSH_DELIVERIES = "pushDeliveries";
    public const VOICE_DELIVERIES = "voiceDeliveries";
}
