<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\NfcTags;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const AUTHORIZED_GROUPS = "authorizedGroups";
    public const CUSTOMER = "customer";
    public const TRANSACTIONS = "transactions";
    public const PHYSICAL_CHECK_RECEIPTS = "physicalCheckReceipts";
    public const WALLET_PASSES = "walletPasses";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
}
