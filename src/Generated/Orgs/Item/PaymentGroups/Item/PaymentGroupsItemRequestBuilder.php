<?php

namespace Tillor\Generated\Orgs\Item\PaymentGroups\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\PaymentGroup;
use Tillor\Generated\Models\PaymentGroupWithRelations;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\PaymentGroups\Item\AssignToInvoice\AssignToInvoiceRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentGroups\Item\Payments\PaymentsRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentGroups\Item\SyncPayments\SyncPaymentsRequestBuilder;
use Tillor\Generated\Orgs\Item\PaymentGroups\Item\UnassignFromInvoice\UnassignFromInvoiceRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/payment-groups/{id}
*/
class PaymentGroupsItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The assignToInvoice property
    */
    public function assignToInvoice(): AssignToInvoiceRequestBuilder {
        return new AssignToInvoiceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The payments property
    */
    public function payments(): PaymentsRequestBuilder {
        return new PaymentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The syncPayments property
    */
    public function syncPayments(): SyncPaymentsRequestBuilder {
        return new SyncPaymentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The unassignFromInvoice property
    */
    public function unassignFromInvoice(): UnassignFromInvoiceRequestBuilder {
        return new UnassignFromInvoiceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new PaymentGroupsItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/payment-groups/{id}{?include*,withStats*}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Deletes an OPEN payment group. Member payments are unlinked from the group (ON DELETE SET NULL); payment rows are not deleted.
     * @param PaymentGroupsItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PaymentGroupsDeleteResponse|null>
     * @throws Exception
    */
    public function delete(?PaymentGroupsItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toDeleteRequestInformation($requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [PaymentGroupsDeleteResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Retrieves a payment group by its ID, optionally with member payments and assigned invoice. Pass `withStats` (e.g. `true`, `yes`, bare `?withStats`) to add `paymentCount`, `totalAmount`, and `totalAmountRemaining` (when member refunds apply) aggregated across member payments (same fields as the list endpoint).
     * @param PaymentGroupsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PaymentGroupWithRelations|null>
     * @throws Exception
    */
    public function get(?PaymentGroupsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [PaymentGroupWithRelations::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Updates an OPEN payment group: `name`, `description`, and/or `metadata` (integration JSON; send `null` to clear `metadata`). ASSIGNED groups are immutable.
     * @param PaymentGroupsPatchRequestBody $body The request body
     * @param PaymentGroupsItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PaymentGroup|null>
     * @throws Exception
    */
    public function patch(PaymentGroupsPatchRequestBody $body, ?PaymentGroupsItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [PaymentGroup::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Deletes an OPEN payment group. Member payments are unlinked from the group (ON DELETE SET NULL); payment rows are not deleted.
     * @param PaymentGroupsItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(?PaymentGroupsItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::DELETE;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Retrieves a payment group by its ID, optionally with member payments and assigned invoice. Pass `withStats` (e.g. `true`, `yes`, bare `?withStats`) to add `paymentCount`, `totalAmount`, and `totalAmountRemaining` (when member refunds apply) aggregated across member payments (same fields as the list endpoint).
     * @param PaymentGroupsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PaymentGroupsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Updates an OPEN payment group: `name`, `description`, and/or `metadata` (integration JSON; send `null` to clear `metadata`). ASSIGNED groups are immutable.
     * @param PaymentGroupsPatchRequestBody $body The request body
     * @param PaymentGroupsItemRequestBuilderPatchRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPatchRequestInformation(PaymentGroupsPatchRequestBody $body, ?PaymentGroupsItemRequestBuilderPatchRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return PaymentGroupsItemRequestBuilder
    */
    public function withUrl(string $rawUrl): PaymentGroupsItemRequestBuilder {
        return new PaymentGroupsItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
