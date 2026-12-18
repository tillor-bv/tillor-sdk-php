<?php

namespace Tillor\Generated\Orgs\Item\Inbox;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class InboxRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var InboxRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?InboxRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new InboxRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param InboxRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?InboxRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new InboxRequestBuilderGetQueryParameters.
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
     * @return InboxRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $aiAssistantMode = null, ?string $aiAssistantPausedUntil = null, ?string $aiHandoffId = null, ?string $channel = null, ?string $contactId = null, ?string $createdAt = null, ?string $customerId = null, ?string $emailReplyTokenId = null, ?array $escapedInclude = null, ?string $eventId = null, ?string $externalThreadId = null, ?bool $hasAiHandoffs = null, ?bool $hasContact = null, ?bool $hasCustomer = null, ?bool $hasEmailReplyTokens = null, ?bool $hasEvents = null, ?bool $hasMessages = null, ?bool $hasNoAiHandoffs = null, ?bool $hasNoContact = null, ?bool $hasNoCustomer = null, ?bool $hasNoEmailReplyTokens = null, ?bool $hasNoEvents = null, ?bool $hasNoMessages = null, ?bool $hasNoSendOperations = null, ?bool $hasNoTags = null, ?bool $hasNoTasks = null, ?bool $hasSendOperations = null, ?bool $hasTags = null, ?bool $hasTasks = null, ?bool $hasUnread = null, ?string $lastMessageAt = null, ?string $lastMessageDirection = null, ?string $lastMessagePreview = null, ?int $limit = null, ?string $messageId = null, ?int $page = null, ?string $participantAvatarS3Folder = null, ?string $participantAvatarS3Key = null, ?string $participantCurrentPageUrl = null, ?string $participantCustomFields = null, ?string $participantDisplayName = null, ?string $participantEmail = null, ?string $participantExternalId = null, ?string $participantIpAddress = null, ?string $participantLastSeenAt = null, ?string $participantLocale = null, ?string $participantPhone = null, ?string $participantTracingData = null, ?string $participantTypingExpiresAt = null, ?string $participantUnreadFollowupEmailSentAt = null, ?string $participantUserAgent = null, ?string $pinnedAt = null, ?string $search = null, ?string $sendOperationId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $staffTypingExpiresAt = null, ?string $status = null, ?string $tagId = null, ?string $taskId = null, ?string $updatedAt = null): InboxRequestBuilderGetQueryParameters {
        return new InboxRequestBuilderGetQueryParameters($aiAssistantMode, $aiAssistantPausedUntil, $aiHandoffId, $channel, $contactId, $createdAt, $customerId, $emailReplyTokenId, $escapedInclude, $eventId, $externalThreadId, $hasAiHandoffs, $hasContact, $hasCustomer, $hasEmailReplyTokens, $hasEvents, $hasMessages, $hasNoAiHandoffs, $hasNoContact, $hasNoCustomer, $hasNoEmailReplyTokens, $hasNoEvents, $hasNoMessages, $hasNoSendOperations, $hasNoTags, $hasNoTasks, $hasSendOperations, $hasTags, $hasTasks, $hasUnread, $lastMessageAt, $lastMessageDirection, $lastMessagePreview, $limit, $messageId, $page, $participantAvatarS3Folder, $participantAvatarS3Key, $participantCurrentPageUrl, $participantCustomFields, $participantDisplayName, $participantEmail, $participantExternalId, $participantIpAddress, $participantLastSeenAt, $participantLocale, $participantPhone, $participantTracingData, $participantTypingExpiresAt, $participantUnreadFollowupEmailSentAt, $participantUserAgent, $pinnedAt, $search, $sendOperationId, $sortBy, $sortDir, $staffTypingExpiresAt, $status, $tagId, $taskId, $updatedAt);
    }

}
