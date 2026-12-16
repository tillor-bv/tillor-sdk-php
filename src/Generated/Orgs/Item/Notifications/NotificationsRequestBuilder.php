<?php

namespace Tillor\Generated\Orgs\Item\Notifications;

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
use Tillor\Generated\Orgs\Item\Notifications\External\ExternalRequestBuilder;
use Tillor\Generated\Orgs\Item\Notifications\Item\NotificationsItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/notifications
*/
class NotificationsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The external property
    */
    public function external(): ExternalRequestBuilder {
        return new ExternalRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.notifications.item collection
     * @param string $id Unique identifier of the item
     * @return NotificationsItemRequestBuilder
    */
    public function byId(string $id): NotificationsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new NotificationsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new NotificationsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/notifications{?createdAt*,createdByApiKeyId*,createdByApiKeyName*,customerId*,deliveryChannel*,emailDeliveryId*,externalReference*,externalSource*,hasCustomer*,hasEmailDeliveries*,hasInvoice*,hasNoCustomer*,hasNoEmailDeliveries*,hasNoInvoice*,hasNoPayment*,hasNoPostDeliveries*,hasNoPushDeliveries*,hasNoSmsDeliveries*,hasNoTriggeredByUser*,hasNoVoiceDeliveries*,hasNoWhatsappDeliveries*,hasPayment*,hasPostDeliveries*,hasPushDeliveries*,hasSmsDeliveries*,hasTriggeredByUser*,hasVoiceDeliveries*,hasWhatsappDeliveries*,include*,invoiceId*,limit*,metadata*,notificationName*,notificationType*,overviewAttemptFilter*,page*,paymentId*,postDeliveryId*,pushDeliveryId*,recipientReadAt*,recipientUserId*,search*,smsDeliveryId*,sortBy*,sortDir*,source*,triggeredByUserId*,updatedAt*,voiceDeliveryId*,whatsappDeliveryId*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists notification deliveries with pagination, filtering, sorting, and includes. Use overviewAttemptFilter for card-specific status scopes, deliveryChannel to filter by channel (EMAIL, SMS, POST, WHATSAPP, PUSH), and include for relations.
     * @param NotificationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<NotificationsGetResponse|null>
     * @throws Exception
    */
    public function get(?NotificationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [NotificationsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists notification deliveries with pagination, filtering, sorting, and includes. Use overviewAttemptFilter for card-specific status scopes, deliveryChannel to filter by channel (EMAIL, SMS, POST, WHATSAPP, PUSH), and include for relations.
     * @param NotificationsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?NotificationsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return NotificationsRequestBuilder
    */
    public function withUrl(string $rawUrl): NotificationsRequestBuilder {
        return new NotificationsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
