<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Messages;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns paginated messages for an inbox thread in chronological order. Omit page to load the latest page first; use previousPage to load older messages.
*/
class MessagesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $attachmentId 
    */
    public ?string $attachmentId = null;
    
    /**
     * @var string|null $body 
    */
    public ?string $body = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $deletedAt 
    */
    public ?string $deletedAt = null;
    
    /**
     * @var string|null $deliveredAt 
    */
    public ?string $deliveredAt = null;
    
    /**
     * @var string|null $deliveryErrorMessage 
    */
    public ?string $deliveryErrorMessage = null;
    
    /**
     * @var string|null $direction 
    */
    public ?string $direction = null;
    
    /**
     * @var string|null $editedAt 
    */
    public ?string $editedAt = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $externalMessageId 
    */
    public ?string $externalMessageId = null;
    
    /**
     * @var string|null $failedAt 
    */
    public ?string $failedAt = null;
    
    /**
     * @var bool|null $hasAttachments 
    */
    public ?bool $hasAttachments = null;
    
    /**
     * @var bool|null $hasNoAttachments 
    */
    public ?bool $hasNoAttachments = null;
    
    /**
     * @var bool|null $hasNoReplies 
    */
    public ?bool $hasNoReplies = null;
    
    /**
     * @var bool|null $hasNoReplyToMessage 
    */
    public ?bool $hasNoReplyToMessage = null;
    
    /**
     * @var bool|null $hasNoSentByUser 
    */
    public ?bool $hasNoSentByUser = null;
    
    /**
     * @var bool|null $hasReplies 
    */
    public ?bool $hasReplies = null;
    
    /**
     * @var bool|null $hasReplyToMessage 
    */
    public ?bool $hasReplyToMessage = null;
    
    /**
     * @var bool|null $hasSentByUser 
    */
    public ?bool $hasSentByUser = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $metadata 
    */
    public ?string $metadata = null;
    
    /**
     * @var string|null $outboundSenderType 
    */
    public ?string $outboundSenderType = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $reactions 
    */
    public ?string $reactions = null;
    
    /**
     * @var string|null $readAt 
    */
    public ?string $readAt = null;
    
    /**
     * @var string|null $replyId 
    */
    public ?string $replyId = null;
    
    /**
     * @var string|null $replyToMessageId 
    */
    public ?string $replyToMessageId = null;
    
    /**
     * @var string|null $sentAt 
    */
    public ?string $sentAt = null;
    
    /**
     * @var string|null $sentByUserId 
    */
    public ?string $sentByUserId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * Instantiates a new MessagesRequestBuilderGetQueryParameters and sets the default values.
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
    */
    public function __construct(?string $attachmentId = null, ?string $body = null, ?string $createdAt = null, ?string $deletedAt = null, ?string $deliveredAt = null, ?string $deliveryErrorMessage = null, ?string $direction = null, ?string $editedAt = null, ?array $escapedInclude = null, ?string $externalMessageId = null, ?string $failedAt = null, ?bool $hasAttachments = null, ?bool $hasNoAttachments = null, ?bool $hasNoReplies = null, ?bool $hasNoReplyToMessage = null, ?bool $hasNoSentByUser = null, ?bool $hasReplies = null, ?bool $hasReplyToMessage = null, ?bool $hasSentByUser = null, ?int $limit = null, ?string $metadata = null, ?string $outboundSenderType = null, ?int $page = null, ?string $reactions = null, ?string $readAt = null, ?string $replyId = null, ?string $replyToMessageId = null, ?string $sentAt = null, ?string $sentByUserId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null) {
        $this->attachmentId = $attachmentId;
        $this->body = $body;
        $this->createdAt = $createdAt;
        $this->deletedAt = $deletedAt;
        $this->deliveredAt = $deliveredAt;
        $this->deliveryErrorMessage = $deliveryErrorMessage;
        $this->direction = $direction;
        $this->editedAt = $editedAt;
        $this->escapedInclude = $escapedInclude?? [];
        $this->externalMessageId = $externalMessageId;
        $this->failedAt = $failedAt;
        $this->hasAttachments = $hasAttachments;
        $this->hasNoAttachments = $hasNoAttachments;
        $this->hasNoReplies = $hasNoReplies;
        $this->hasNoReplyToMessage = $hasNoReplyToMessage;
        $this->hasNoSentByUser = $hasNoSentByUser;
        $this->hasReplies = $hasReplies;
        $this->hasReplyToMessage = $hasReplyToMessage;
        $this->hasSentByUser = $hasSentByUser;
        $this->limit = $limit;
        $this->metadata = $metadata;
        $this->outboundSenderType = $outboundSenderType;
        $this->page = $page;
        $this->reactions = $reactions;
        $this->readAt = $readAt;
        $this->replyId = $replyId;
        $this->replyToMessageId = $replyToMessageId;
        $this->sentAt = $sentAt;
        $this->sentByUserId = $sentByUserId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
    }

}
