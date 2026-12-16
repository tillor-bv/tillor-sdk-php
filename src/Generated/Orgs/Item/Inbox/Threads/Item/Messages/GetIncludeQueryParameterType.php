<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Messages;

use Microsoft\Kiota\Abstractions\Enum;

class GetIncludeQueryParameterType extends Enum {
    public const THREAD = "thread";
    public const SENT_BY_USER = "sentByUser";
    public const REPLY_TO_MESSAGE = "replyToMessage";
    public const REPLIES = "replies";
    public const ATTACHMENTS = "attachments";
    public const AI_SOURCES = "aiSources";
}
