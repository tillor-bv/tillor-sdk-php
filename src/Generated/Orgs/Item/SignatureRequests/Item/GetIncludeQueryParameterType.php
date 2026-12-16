<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const CUSTOMER = "customer";
    public const SOURCE_DOCUMENT = "sourceDocument";
    public const SIGNED_DOCUMENT = "signedDocument";
    public const SIGNERS = "signers";
    public const FIELDS = "fields";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
}
