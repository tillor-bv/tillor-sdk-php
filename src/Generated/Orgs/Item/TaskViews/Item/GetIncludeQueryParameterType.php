<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Item;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const SHARED_WITH = "sharedWith";
    public const SHARED_WITH_GROUPS = "sharedWithGroups";
    public const OWNER = "owner";
    public const TASKS = "tasks";
    public const USER_STATES = "userStates";
    public const SHARES = "shares";
    public const FOLLOWS = "follows";
    public const EVENT_LOGS = "eventLogs";
    public const AUDIT_LOGS = "auditLogs";
}
