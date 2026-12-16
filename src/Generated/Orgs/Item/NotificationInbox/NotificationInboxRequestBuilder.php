<?php

namespace Tillor\Generated\Orgs\Item\NotificationInbox;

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
use Tillor\Generated\Orgs\Item\NotificationInbox\Item\NotificationInboxItemRequestBuilder;
use Tillor\Generated\Orgs\Item\NotificationInbox\MarkRead\MarkReadRequestBuilder;
use Tillor\Generated\Orgs\Item\NotificationInbox\MarkUnread\MarkUnreadRequestBuilder;
use Tillor\Generated\Orgs\Item\NotificationInbox\UnreadCount\UnreadCountRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/notification-inbox
*/
class NotificationInboxRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The markRead property
    */
    public function markRead(): MarkReadRequestBuilder {
        return new MarkReadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The markUnread property
    */
    public function markUnread(): MarkUnreadRequestBuilder {
        return new MarkUnreadRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unreadCount property
    */
    public function unreadCount(): UnreadCountRequestBuilder {
        return new UnreadCountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.notificationInbox.item collection
     * @param string $id Unique identifier of the item
     * @return NotificationInboxItemRequestBuilder
    */
    public function byId(string $id): NotificationInboxItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new NotificationInboxItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new NotificationInboxRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/notification-inbox{?createdAt*,createdByApiKeyId*,createdByApiKeyName*,customerId*,emailDeliveryId*,externalReference*,externalSource*,hasCustomer*,hasEmailDeliveries*,hasInvoice*,hasNoCustomer*,hasNoEmailDeliveries*,hasNoInvoice*,hasNoPayment*,hasNoPostDeliveries*,hasNoPushDeliveries*,hasNoSmsDeliveries*,hasNoTriggeredByUser*,hasNoVoiceDeliveries*,hasNoWhatsappDeliveries*,hasPayment*,hasPostDeliveries*,hasPushDeliveries*,hasSmsDeliveries*,hasTriggeredByUser*,hasVoiceDeliveries*,hasWhatsappDeliveries*,invoiceId*,limit*,metadata*,notificationName*,notificationType*,page*,paymentId*,postDeliveryId*,pushDeliveryId*,smsDeliveryId*,sortBy*,sortDir*,source*,triggeredByUserId*,unread*,updatedAt*,voiceDeliveryId*,whatsappDeliveryId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists the notifications sent to the caller, newest first, one item per notification whatever the number of channels. Pass unread=true for unread items only.
     * @param NotificationInboxRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<NotificationInboxGetResponse|null>
     * @throws Exception
    */
    public function get(?NotificationInboxRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [NotificationInboxGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists the notifications sent to the caller, newest first, one item per notification whatever the number of channels. Pass unread=true for unread items only.
     * @param NotificationInboxRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?NotificationInboxRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return NotificationInboxRequestBuilder
    */
    public function withUrl(string $rawUrl): NotificationInboxRequestBuilder {
        return new NotificationInboxRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
