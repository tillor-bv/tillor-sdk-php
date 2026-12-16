<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Messages;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class MessagesRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var MessagesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?MessagesRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new MessagesRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param MessagesRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?MessagesRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new MessagesRequestBuilderGetQueryParameters.
     * @param string|null $attachmentId 
     * @param string|null $body 
     * @param string|null $createdAt 
     * @param string|null $deletedAt 
     * @param string|null $deliveredAt 
     * @param string|null $deliveryErrorMessage 
     * @param string|null $direction 
     * @param string|null $editedAt 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $externalMessageId 
     * @param string|null $failedAt 
     * @param bool|null $hasAttachments 
     * @param bool|null $hasNoAttachments 
     * @param bool|null $hasNoReplies 
     * @param bool|null $hasNoReplyToMessage 
     * @param bool|null $hasNoSentByUser 
     * @param bool|null $hasReplies 
     * @param bool|null $hasReplyToMessage 
     * @param bool|null $hasSentByUser 
     * @param int|null $limit 
     * @param string|null $metadata 
     * @param string|null $outboundSenderType 
     * @param int|null $page 
     * @param string|null $reactions 
     * @param string|null $readAt 
     * @param string|null $replyId 
     * @param string|null $replyToMessageId 
     * @param string|null $sentAt 
     * @param string|null $sentByUserId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @return MessagesRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $attachmentId = null, ?string $body = null, ?string $createdAt = null, ?string $deletedAt = null, ?string $deliveredAt = null, ?string $deliveryErrorMessage = null, ?string $direction = null, ?string $editedAt = null, ?array $escapedInclude = null, ?string $externalMessageId = null, ?string $failedAt = null, ?bool $hasAttachments = null, ?bool $hasNoAttachments = null, ?bool $hasNoReplies = null, ?bool $hasNoReplyToMessage = null, ?bool $hasNoSentByUser = null, ?bool $hasReplies = null, ?bool $hasReplyToMessage = null, ?bool $hasSentByUser = null, ?int $limit = null, ?string $metadata = null, ?string $outboundSenderType = null, ?int $page = null, ?string $reactions = null, ?string $readAt = null, ?string $replyId = null, ?string $replyToMessageId = null, ?string $sentAt = null, ?string $sentByUserId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null): MessagesRequestBuilderGetQueryParameters {
        return new MessagesRequestBuilderGetQueryParameters($attachmentId, $body, $createdAt, $deletedAt, $deliveredAt, $deliveryErrorMessage, $direction, $editedAt, $escapedInclude, $externalMessageId, $failedAt, $hasAttachments, $hasNoAttachments, $hasNoReplies, $hasNoReplyToMessage, $hasNoSentByUser, $hasReplies, $hasReplyToMessage, $hasSentByUser, $limit, $metadata, $outboundSenderType, $page, $reactions, $readAt, $replyId, $replyToMessageId, $sentAt, $sentByUserId, $sortBy, $sortDir);
    }

}
