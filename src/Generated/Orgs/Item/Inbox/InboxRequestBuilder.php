<?php

namespace Tillor\Generated\Orgs\Item\Inbox;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Inbox\ChannelAvailability\ChannelAvailabilityRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Messages\MessagesRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\SyncMessengerConversations\SyncMessengerConversationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Tags\TagsRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\ThreadsRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\TranslationSettings\TranslationSettingsRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\UnreadCount\UnreadCountRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Website\WebsiteRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/inbox
*/
class InboxRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The channelAvailability property
    */
    public function channelAvailability(): ChannelAvailabilityRequestBuilder {
        return new ChannelAvailabilityRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The messages property
    */
    public function messages(): MessagesRequestBuilder {
        return new MessagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The syncMessengerConversations property
    */
    public function syncMessengerConversations(): SyncMessengerConversationsRequestBuilder {
        return new SyncMessengerConversationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tags property
    */
    public function tags(): TagsRequestBuilder {
        return new TagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The threads property
    */
    public function threads(): ThreadsRequestBuilder {
        return new ThreadsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The translationSettings property
    */
    public function translationSettings(): TranslationSettingsRequestBuilder {
        return new TranslationSettingsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unreadCount property
    */
    public function unreadCount(): UnreadCountRequestBuilder {
        return new UnreadCountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The website property
    */
    public function website(): WebsiteRequestBuilder {
        return new WebsiteRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new InboxRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/inbox{?aiAssistantMode*,aiAssistantPausedUntil*,aiHandoffId*,channel*,contactId*,createdAt*,customerId*,emailReplyTokenId*,eventId*,externalThreadId*,hasAiHandoffs*,hasContact*,hasCustomer*,hasEmailReplyTokens*,hasEvents*,hasMessages*,hasNoAiHandoffs*,hasNoContact*,hasNoCustomer*,hasNoEmailReplyTokens*,hasNoEvents*,hasNoMessages*,hasNoSendOperations*,hasNoTags*,hasNoTasks*,hasSendOperations*,hasTags*,hasTasks*,hasUnread*,include*,lastMessageAt*,lastMessageDirection*,lastMessagePreview*,limit*,messageId*,page*,participantAvatarS3Folder*,participantAvatarS3Key*,participantCurrentPageUrl*,participantCustomFields*,participantDisplayName*,participantEmail*,participantExternalId*,participantIpAddress*,participantLastSeenAt*,participantLocale*,participantPhone*,participantTracingData*,participantTypingExpiresAt*,participantUnreadFollowupEmailSentAt*,participantUserAgent*,pinnedAt*,search*,sendOperationId*,sortBy*,sortDir*,staffTypingExpiresAt*,status*,tagId*,taskId*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists omnichannel inbox conversation threads for the organization.
     * @param InboxRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InboxGetResponse|null>
     * @throws Exception
    */
    public function get(?InboxRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                '400' => [TillorError::class, 'createFromDiscriminatorValue'],
                '401' => [TillorError::class, 'createFromDiscriminatorValue'],
                '403' => [TillorError::class, 'createFromDiscriminatorValue'],
                '404' => [TillorError::class, 'createFromDiscriminatorValue'],
                '409' => [ConflictError::class, 'createFromDiscriminatorValue'],
                '410' => [TillorError::class, 'createFromDiscriminatorValue'],
                '416' => [TillorError::class, 'createFromDiscriminatorValue'],
                '422' => [UnprocessableContentError::class, 'createFromDiscriminatorValue'],
                '429' => [TooManyRequestsError::class, 'createFromDiscriminatorValue'],
                '500' => [TillorError::class, 'createFromDiscriminatorValue'],
                '503' => [TillorError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [InboxGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists omnichannel inbox conversation threads for the organization.
     * @param InboxRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?InboxRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return InboxRequestBuilder
    */
    public function withUrl(string $rawUrl): InboxRequestBuilder {
        return new InboxRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
