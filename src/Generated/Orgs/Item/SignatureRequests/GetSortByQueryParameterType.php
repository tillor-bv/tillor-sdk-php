<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests;

use Microsoft\Kiota\Abstractions\Enum;

class GetSortByQueryParameterType extends Enum {
    public const ID = "id";
    public const TITLE = "title";
    public const MESSAGE = "message";
    public const STATUS = "status";
    public const CUSTOMER_ID = "customerId";
    public const SOURCE_DOCUMENT_ID = "sourceDocumentId";
    public const SOURCE_KEY = "sourceKey";
    public const SOURCE_SHA256 = "sourceSha256";
    public const PAGE_COUNT = "pageCount";
    public const SIGNED_DOCUMENT_ID = "signedDocumentId";
    public const SIGNED_SHA256 = "signedSha256";
    public const STAMPED_SHA256 = "stampedSha256";
    public const SEAL_FINGERPRINT = "sealFingerprint";
    public const TIMESTAMPED_AT = "timestampedAt";
    public const TIMESTAMP_AUTHORITY = "timestampAuthority";
    public const EXPIRES_AT = "expiresAt";
    public const REMINDER_AFTER_DAYS = "reminderAfterDays";
    public const SENT_AT = "sentAt";
    public const COMPLETED_AT = "completedAt";
    public const CREATED_BY_ID = "createdById";
    public const CREATED_AT = "createdAt";
    public const UPDATED_AT = "updatedAt";
}
