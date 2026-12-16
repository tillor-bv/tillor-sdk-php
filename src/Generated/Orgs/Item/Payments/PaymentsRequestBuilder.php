<?php

namespace Tillor\Generated\Orgs\Item\Payments;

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
use Tillor\Generated\Orgs\Item\Payments\External\ExternalRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\IngestExternal\IngestExternalRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Item\ItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Manual\ManualRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\MethodStatuses\MethodStatusesRequestBuilder;
use Tillor\Generated\Orgs\Item\Payments\Unassigned\UnassignedRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/payments
*/
class PaymentsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The external property
    */
    public function external(): ExternalRequestBuilder {
        return new ExternalRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The ingestExternal property
    */
    public function ingestExternal(): IngestExternalRequestBuilder {
        return new IngestExternalRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The manual property
    */
    public function manual(): ManualRequestBuilder {
        return new ManualRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The methodStatuses property
    */
    public function methodStatuses(): MethodStatusesRequestBuilder {
        return new MethodStatusesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unassigned property
    */
    public function unassigned(): UnassignedRequestBuilder {
        return new UnassignedRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.payments.item collection
     * @param string $id Unique identifier of the item
     * @return ItemRequestBuilder
    */
    public function byId(string $id): ItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['%2Did'] = $id;
        return new ItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PaymentsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/payments{?accountingSoftwareMetadata*,accountingSoftwareProvider*,amount*,amountRefunded*,amountRemaining*,auditLogId*,cardFingerprint*,channel*,channelInfo*,commentId*,createdAt*,createdById*,currency*,customerId*,delayUntil*,description*,errorMessage*,errorMessageTranslationKey*,eventLogId*,expiresAt*,hasAuditLogs*,hasComments*,hasCreatedBy*,hasCustomer*,hasEventLogs*,hasInvoice*,hasMandate*,hasNoAuditLogs*,hasNoComments*,hasNoCreatedBy*,hasNoCustomer*,hasNoEventLogs*,hasNoInvoice*,hasNoMandate*,hasNoNotificationDeliveries*,hasNoPaymentGroup*,hasNoPaymentReport*,hasNoStatusChanges*,hasNotificationDeliveries*,hasPaymentGroup*,hasPaymentReport*,hasStatusChanges*,include*,invoiceId*,limit*,mandateId*,maskedNumber*,method*,notificationDeliveryId*,page*,paidAt*,paymentGroupId*,paymentReportId*,provider*,reference*,search*,sortBy*,sortDir*,status*,statusChangeId*,updatedAt*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Lists payments with filtering, sorting, pagination, optional includes, and relation-exists filters (`has{Relation}` style). Search matches Tillor payment IDs, references, descriptions, customers, and invoices. Use `cardFingerprint` for an exact match on Mollie `channelInfo.details.cardFingerprint`, `maskedNumber` for an exact match on `channelInfo.details.maskedNumber` or `cardMaskedNumber`, or pass the same values via `search`. Json path filters such as `channelInfo.details.maskedNumber` are also supported.
     * @param PaymentsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PaymentsGetResponse|null>
     * @throws Exception
    */
    public function get(?PaymentsRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [PaymentsGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Lists payments with filtering, sorting, pagination, optional includes, and relation-exists filters (`has{Relation}` style). Search matches Tillor payment IDs, references, descriptions, customers, and invoices. Use `cardFingerprint` for an exact match on Mollie `channelInfo.details.cardFingerprint`, `maskedNumber` for an exact match on `channelInfo.details.maskedNumber` or `cardMaskedNumber`, or pass the same values via `search`. Json path filters such as `channelInfo.details.maskedNumber` are also supported.
     * @param PaymentsRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PaymentsRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return PaymentsRequestBuilder
    */
    public function withUrl(string $rawUrl): PaymentsRequestBuilder {
        return new PaymentsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
