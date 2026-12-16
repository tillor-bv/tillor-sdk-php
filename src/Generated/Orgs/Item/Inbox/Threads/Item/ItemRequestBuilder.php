<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\InboxThreadWithRelations;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Archive\ArchiveRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\DetectLanguage\DetectLanguageRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\EnsureTranslations\EnsureTranslationsRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Export\ExportRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\GenerateAiDraftReply\GenerateAiDraftReplyRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\MarkInboundDelivered\MarkInboundDeliveredRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Messages\MessagesRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantAvatar\ParticipantAvatarRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\ParticipantProfile\ParticipantProfileRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Pin\PinRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\PreviewOutboundTranslation\PreviewOutboundTranslationRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Sync\SyncRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Typing\TypingRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Unarchive\UnarchiveRequestBuilder;
use Tillor\Generated\Orgs\Item\Inbox\Threads\Item\Unpin\UnpinRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/inbox/threads/{-id}
*/
class ItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The archive property
    */
    public function archive(): ArchiveRequestBuilder {
        return new ArchiveRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The detectLanguage property
    */
    public function detectLanguage(): DetectLanguageRequestBuilder {
        return new DetectLanguageRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The ensureTranslations property
    */
    public function ensureTranslations(): EnsureTranslationsRequestBuilder {
        return new EnsureTranslationsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The export property
    */
    public function export(): ExportRequestBuilder {
        return new ExportRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The generateAiDraftReply property
    */
    public function generateAiDraftReply(): GenerateAiDraftReplyRequestBuilder {
        return new GenerateAiDraftReplyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The markInboundDelivered property
    */
    public function markInboundDelivered(): MarkInboundDeliveredRequestBuilder {
        return new MarkInboundDeliveredRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The messages property
    */
    public function messages(): MessagesRequestBuilder {
        return new MessagesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The participantAvatar property
    */
    public function participantAvatar(): ParticipantAvatarRequestBuilder {
        return new ParticipantAvatarRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The participantProfile property
    */
    public function participantProfile(): ParticipantProfileRequestBuilder {
        return new ParticipantProfileRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pin property
    */
    public function pin(): PinRequestBuilder {
        return new PinRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The previewOutboundTranslation property
    */
    public function previewOutboundTranslation(): PreviewOutboundTranslationRequestBuilder {
        return new PreviewOutboundTranslationRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sync property
    */
    public function sync(): SyncRequestBuilder {
        return new SyncRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The typing property
    */
    public function typing(): TypingRequestBuilder {
        return new TypingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unarchive property
    */
    public function unarchive(): UnarchiveRequestBuilder {
        return new UnarchiveRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unpin property
    */
    public function unpin(): UnpinRequestBuilder {
        return new UnpinRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/inbox/threads/{%2Did}{?include*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Returns a single inbox thread (metadata without messages).
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<GetResponse|null>
     * @throws Exception
    */
    public function get(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [GetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Partially updates an inbox thread. Use `hasUnread` to mark a conversation read or unread. Use `aiAssistantMode` to force the AI assistant on, off, or back to automatic (30-minute pause after staff replies). Use `tagIds` to replace assigned inbox tags (requires inbox:write).
     * @param PatchRequestBody $body The request body
     * @param ItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<InboxThreadWithRelations|null>
     * @throws Exception
    */
    public function patch(PatchRequestBody $body, ?ItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPatchRequestInformation($body, $requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [InboxThreadWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Returns a single inbox thread (metadata without messages).
     * @param ItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Partially updates an inbox thread. Use `hasUnread` to mark a conversation read or unread. Use `aiAssistantMode` to force the AI assistant on, off, or back to automatic (30-minute pause after staff replies). Use `tagIds` to replace assigned inbox tags (requires inbox:write).
     * @param PatchRequestBody $body The request body
     * @param ItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(PatchRequestBody $body, ?ItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::PATCH;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return ItemRequestBuilder
    */
    public function withUrl(string $rawUrl): ItemRequestBuilder {
        return new ItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
