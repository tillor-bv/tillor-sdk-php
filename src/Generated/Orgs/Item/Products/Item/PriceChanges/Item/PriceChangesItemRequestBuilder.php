<?php

namespace Tillor\Generated\Orgs\Item\Products\Item\PriceChanges\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\ProductPriceChange;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/products/{-id}/price-changes/{id}
*/
class PriceChangesItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new PriceChangesItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/products/{%2Did}/price-changes/{id}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Removes a pending price change. Applied changes are history and cannot be deleted, except by a super admin with `force`.
     * @param PriceChangesDeleteRequestBody $body The request body
     * @param PriceChangesItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ProductPriceChange|null>
     * @throws Exception
    */
    public function delete(PriceChangesDeleteRequestBody $body, ?PriceChangesItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toDeleteRequestInformation($body, $requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [ProductPriceChange::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Removes a pending price change. Applied changes are history and cannot be deleted, except by a super admin with `force`.
     * @param PriceChangesDeleteRequestBody $body The request body
     * @param PriceChangesItemRequestBuilderDeleteRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toDeleteRequestInformation(PriceChangesDeleteRequestBody $body, ?PriceChangesItemRequestBuilderDeleteRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::DELETE;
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
     * @return PriceChangesItemRequestBuilder
    */
    public function withUrl(string $rawUrl): PriceChangesItemRequestBuilder {
        return new PriceChangesItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
