<?php

namespace Tillor\Generated\Orgs\Item\Audit\Integrity;

use Microsoft\Kiota\Abstractions\Enum;

class IntegrityGetResponse_broken_reason extends Enum {
    public const CHECKPOINT_AHEAD_OF_CHAIN = "checkpointAheadOfChain";
    public const CHECKPOINT_COPY_MISMATCH = "checkpointCopyMismatch";
    public const CHECKPOINT_MISMATCH = "checkpointMismatch";
    public const CHECKPOINT_TAMPERED = "checkpointTampered";
    public const CONTENT_CHANGED = "contentChanged";
    public const HEAD_MISMATCH = "headMismatch";
    public const LINK_BROKEN = "linkBroken";
    public const MISSING_ROW = "missingRow";
}
