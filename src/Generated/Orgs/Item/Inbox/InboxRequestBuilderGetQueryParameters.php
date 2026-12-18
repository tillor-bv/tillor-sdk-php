<?php

namespace Tillor\Generated\Orgs\Item\Inbox;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Lists omnichannel inbox conversation threads for the organization.
*/
class InboxRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $aiAssistantMode 
    */
    public ?string $aiAssistantMode = null;
    
    /**
     * @var string|null $aiAssistantPausedUntil 
    */
    public ?string $aiAssistantPausedUntil = null;
    
    /**
     * @var string|null $aiHandoffId 
    */
    public ?string $aiHandoffId = null;
    
    /**
     * @var string|null $channel 
    */
    public ?string $channel = null;
    
    /**
     * @var string|null $contactId 
    */
    public ?string $contactId = null;
    
    /**
     * @var string|null $createdAt 
    */
    public ?string $createdAt = null;
    
    /**
     * @var string|null $customerId 
    */
    public ?string $customerId = null;
    
    /**
     * @var string|null $emailReplyTokenId 
    */
    public ?string $emailReplyTokenId = null;
    
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * @var string|null $eventId 
    */
    public ?string $eventId = null;
    
    /**
     * @var string|null $externalThreadId 
    */
    public ?string $externalThreadId = null;
    
    /**
     * @var bool|null $hasAiHandoffs 
    */
    public ?bool $hasAiHandoffs = null;
    
    /**
     * @var bool|null $hasContact 
    */
    public ?bool $hasContact = null;
    
    /**
     * @var bool|null $hasCustomer 
    */
    public ?bool $hasCustomer = null;
    
    /**
     * @var bool|null $hasEmailReplyTokens 
    */
    public ?bool $hasEmailReplyTokens = null;
    
    /**
     * @var bool|null $hasEvents 
    */
    public ?bool $hasEvents = null;
    
    /**
     * @var bool|null $hasMessages 
    */
    public ?bool $hasMessages = null;
    
    /**
     * @var bool|null $hasNoAiHandoffs 
    */
    public ?bool $hasNoAiHandoffs = null;
    
    /**
     * @var bool|null $hasNoContact 
    */
    public ?bool $hasNoContact = null;
    
    /**
     * @var bool|null $hasNoCustomer 
    */
    public ?bool $hasNoCustomer = null;
    
    /**
     * @var bool|null $hasNoEmailReplyTokens 
    */
    public ?bool $hasNoEmailReplyTokens = null;
    
    /**
     * @var bool|null $hasNoEvents 
    */
    public ?bool $hasNoEvents = null;
    
    /**
     * @var bool|null $hasNoMessages 
    */
    public ?bool $hasNoMessages = null;
    
    /**
     * @var bool|null $hasNoSendOperations 
    */
    public ?bool $hasNoSendOperations = null;
    
    /**
     * @var bool|null $hasNoTags 
    */
    public ?bool $hasNoTags = null;
    
    /**
     * @var bool|null $hasNoTasks 
    */
    public ?bool $hasNoTasks = null;
    
    /**
     * @var bool|null $hasSendOperations 
    */
    public ?bool $hasSendOperations = null;
    
    /**
     * @var bool|null $hasTags 
    */
    public ?bool $hasTags = null;
    
    /**
     * @var bool|null $hasTasks 
    */
    public ?bool $hasTasks = null;
    
    /**
     * @var bool|null $hasUnread 
    */
    public ?bool $hasUnread = null;
    
    /**
     * @var string|null $lastMessageAt 
    */
    public ?string $lastMessageAt = null;
    
    /**
     * @var string|null $lastMessageDirection 
    */
    public ?string $lastMessageDirection = null;
    
    /**
     * @var string|null $lastMessagePreview 
    */
    public ?string $lastMessagePreview = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $messageId 
    */
    public ?string $messageId = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $participantAvatarS3Folder 
    */
    public ?string $participantAvatarS3Folder = null;
    
    /**
     * @var string|null $participantAvatarS3Key 
    */
    public ?string $participantAvatarS3Key = null;
    
    /**
     * @var string|null $participantCurrentPageUrl 
    */
    public ?string $participantCurrentPageUrl = null;
    
    /**
     * @var string|null $participantCustomFields 
    */
    public ?string $participantCustomFields = null;
    
    /**
     * @var string|null $participantDisplayName 
    */
    public ?string $participantDisplayName = null;
    
    /**
     * @var string|null $participantEmail 
    */
    public ?string $participantEmail = null;
    
    /**
     * @var string|null $participantExternalId 
    */
    public ?string $participantExternalId = null;
    
    /**
     * @var string|null $participantIpAddress 
    */
    public ?string $participantIpAddress = null;
    
    /**
     * @var string|null $participantLastSeenAt 
    */
    public ?string $participantLastSeenAt = null;
    
    /**
     * @var string|null $participantLocale 
    */
    public ?string $participantLocale = null;
    
    /**
     * @var string|null $participantPhone 
    */
    public ?string $participantPhone = null;
    
    /**
     * @var string|null $participantTracingData 
    */
    public ?string $participantTracingData = null;
    
    /**
     * @var string|null $participantTypingExpiresAt 
    */
    public ?string $participantTypingExpiresAt = null;
    
    /**
     * @var string|null $participantUnreadFollowupEmailSentAt 
    */
    public ?string $participantUnreadFollowupEmailSentAt = null;
    
    /**
     * @var string|null $participantUserAgent 
    */
    public ?string $participantUserAgent = null;
    
    /**
     * @var string|null $pinnedAt 
    */
    public ?string $pinnedAt = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sendOperationId 
    */
    public ?string $sendOperationId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $staffTypingExpiresAt 
    */
    public ?string $staffTypingExpiresAt = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * @var string|null $tagId 
    */
    public ?string $tagId = null;
    
    /**
     * @var string|null $taskId 
    */
    public ?string $taskId = null;
    
    /**
     * @var string|null $updatedAt 
    */
    public ?string $updatedAt = null;
    
    /**
     * Instantiates a new InboxRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $aiAssistantMode 
     * @param string|null $aiAssistantPausedUntil 
     * @param string|null $aiHandoffId 
     * @param string|null $channel 
     * @param string|null $contactId 
     * @param string|null $createdAt 
     * @param string|null $customerId 
     * @param string|null $emailReplyTokenId 
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @param string|null $eventId 
     * @param string|null $externalThreadId 
     * @param bool|null $hasAiHandoffs 
     * @param bool|null $hasContact 
     * @param bool|null $hasCustomer 
     * @param bool|null $hasEmailReplyTokens 
     * @param bool|null $hasEvents 
     * @param bool|null $hasMessages 
     * @param bool|null $hasNoAiHandoffs 
     * @param bool|null $hasNoContact 
     * @param bool|null $hasNoCustomer 
     * @param bool|null $hasNoEmailReplyTokens 
     * @param bool|null $hasNoEvents 
     * @param bool|null $hasNoMessages 
     * @param bool|null $hasNoSendOperations 
     * @param bool|null $hasNoTags 
     * @param bool|null $hasNoTasks 
     * @param bool|null $hasSendOperations 
     * @param bool|null $hasTags 
     * @param bool|null $hasTasks 
     * @param bool|null $hasUnread 
     * @param string|null $lastMessageAt 
     * @param string|null $lastMessageDirection 
     * @param string|null $lastMessagePreview 
     * @param int|null $limit 
     * @param string|null $messageId 
     * @param int|null $page 
     * @param string|null $participantAvatarS3Folder 
     * @param string|null $participantAvatarS3Key 
     * @param string|null $participantCurrentPageUrl 
     * @param string|null $participantCustomFields 
     * @param string|null $participantDisplayName 
     * @param string|null $participantEmail 
     * @param string|null $participantExternalId 
     * @param string|null $participantIpAddress 
     * @param string|null $participantLastSeenAt 
     * @param string|null $participantLocale 
     * @param string|null $participantPhone 
     * @param string|null $participantTracingData 
     * @param string|null $participantTypingExpiresAt 
     * @param string|null $participantUnreadFollowupEmailSentAt 
     * @param string|null $participantUserAgent 
     * @param string|null $pinnedAt 
     * @param string|null $search 
     * @param string|null $sendOperationId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $staffTypingExpiresAt 
     * @param string|null $status 
     * @param string|null $tagId 
     * @param string|null $taskId 
     * @param string|null $updatedAt 
    */
    public function __construct(?string $aiAssistantMode = null, ?string $aiAssistantPausedUntil = null, ?string $aiHandoffId = null, ?string $channel = null, ?string $contactId = null, ?string $createdAt = null, ?string $customerId = null, ?string $emailReplyTokenId = null, ?array $escapedInclude = null, ?string $eventId = null, ?string $externalThreadId = null, ?bool $hasAiHandoffs = null, ?bool $hasContact = null, ?bool $hasCustomer = null, ?bool $hasEmailReplyTokens = null, ?bool $hasEvents = null, ?bool $hasMessages = null, ?bool $hasNoAiHandoffs = null, ?bool $hasNoContact = null, ?bool $hasNoCustomer = null, ?bool $hasNoEmailReplyTokens = null, ?bool $hasNoEvents = null, ?bool $hasNoMessages = null, ?bool $hasNoSendOperations = null, ?bool $hasNoTags = null, ?bool $hasNoTasks = null, ?bool $hasSendOperations = null, ?bool $hasTags = null, ?bool $hasTasks = null, ?bool $hasUnread = null, ?string $lastMessageAt = null, ?string $lastMessageDirection = null, ?string $lastMessagePreview = null, ?int $limit = null, ?string $messageId = null, ?int $page = null, ?string $participantAvatarS3Folder = null, ?string $participantAvatarS3Key = null, ?string $participantCurrentPageUrl = null, ?string $participantCustomFields = null, ?string $participantDisplayName = null, ?string $participantEmail = null, ?string $participantExternalId = null, ?string $participantIpAddress = null, ?string $participantLastSeenAt = null, ?string $participantLocale = null, ?string $participantPhone = null, ?string $participantTracingData = null, ?string $participantTypingExpiresAt = null, ?string $participantUnreadFollowupEmailSentAt = null, ?string $participantUserAgent = null, ?string $pinnedAt = null, ?string $search = null, ?string $sendOperationId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $staffTypingExpiresAt = null, ?string $status = null, ?string $tagId = null, ?string $taskId = null, ?string $updatedAt = null) {
        $this->aiAssistantMode = $aiAssistantMode;
        $this->aiAssistantPausedUntil = $aiAssistantPausedUntil;
        $this->aiHandoffId = $aiHandoffId;
        $this->channel = $channel;
        $this->contactId = $contactId;
        $this->createdAt = $createdAt;
        $this->customerId = $customerId;
        $this->emailReplyTokenId = $emailReplyTokenId;
        $this->escapedInclude = $escapedInclude?? [];
        $this->eventId = $eventId;
        $this->externalThreadId = $externalThreadId;
        $this->hasAiHandoffs = $hasAiHandoffs;
        $this->hasContact = $hasContact;
        $this->hasCustomer = $hasCustomer;
        $this->hasEmailReplyTokens = $hasEmailReplyTokens;
        $this->hasEvents = $hasEvents;
        $this->hasMessages = $hasMessages;
        $this->hasNoAiHandoffs = $hasNoAiHandoffs;
        $this->hasNoContact = $hasNoContact;
        $this->hasNoCustomer = $hasNoCustomer;
        $this->hasNoEmailReplyTokens = $hasNoEmailReplyTokens;
        $this->hasNoEvents = $hasNoEvents;
        $this->hasNoMessages = $hasNoMessages;
        $this->hasNoSendOperations = $hasNoSendOperations;
        $this->hasNoTags = $hasNoTags;
        $this->hasNoTasks = $hasNoTasks;
        $this->hasSendOperations = $hasSendOperations;
        $this->hasTags = $hasTags;
        $this->hasTasks = $hasTasks;
        $this->hasUnread = $hasUnread;
        $this->lastMessageAt = $lastMessageAt;
        $this->lastMessageDirection = $lastMessageDirection;
        $this->lastMessagePreview = $lastMessagePreview;
        $this->limit = $limit;
        $this->messageId = $messageId;
        $this->page = $page;
        $this->participantAvatarS3Folder = $participantAvatarS3Folder;
        $this->participantAvatarS3Key = $participantAvatarS3Key;
        $this->participantCurrentPageUrl = $participantCurrentPageUrl;
        $this->participantCustomFields = $participantCustomFields;
        $this->participantDisplayName = $participantDisplayName;
        $this->participantEmail = $participantEmail;
        $this->participantExternalId = $participantExternalId;
        $this->participantIpAddress = $participantIpAddress;
        $this->participantLastSeenAt = $participantLastSeenAt;
        $this->participantLocale = $participantLocale;
        $this->participantPhone = $participantPhone;
        $this->participantTracingData = $participantTracingData;
        $this->participantTypingExpiresAt = $participantTypingExpiresAt;
        $this->participantUnreadFollowupEmailSentAt = $participantUnreadFollowupEmailSentAt;
        $this->participantUserAgent = $participantUserAgent;
        $this->pinnedAt = $pinnedAt;
        $this->search = $search;
        $this->sendOperationId = $sendOperationId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->staffTypingExpiresAt = $staffTypingExpiresAt;
        $this->status = $status;
        $this->tagId = $tagId;
        $this->taskId = $taskId;
        $this->updatedAt = $updatedAt;
    }

}
