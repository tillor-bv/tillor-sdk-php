<?php

namespace Tillor\Generated\Orgs\Item\Webhooks\RetryDeliveries;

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

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/webhooks/retry-deliveries
*/
class RetryDeliveriesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new RetryDeliveriesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/webhooks/retry-deliveries');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Retries webhook dead-letter deliveries. Use `mode: failed` to re-queue permanently failed deliveries and attempt immediate redelivery (synchronous). Use `mode: force` to retry pending scheduled and permanently failed deliveries immediately in the background, ignoring retry wait times. Pass optional `id` to scope to one enabled webhook; omit `id` for all enabled webhooks.
     * @param RetryDeliveriesPostRequestBody $body The request body
     * @param RetryDeliveriesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<RetryDeliveriesPostResponse|null>
     * @throws Exception
    */
    public function post(RetryDeliveriesPostRequestBody $body, ?RetryDeliveriesRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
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
        return $this->requestAdapter->sendAsync($requestInfo, [RetryDeliveriesPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Retries webhook dead-letter deliveries. Use `mode: failed` to re-queue permanently failed deliveries and attempt immediate redelivery (synchronous). Use `mode: force` to retry pending scheduled and permanently failed deliveries immediately in the background, ignoring retry wait times. Pass optional `id` to scope to one enabled webhook; omit `id` for all enabled webhooks.
     * @param RetryDeliveriesPostRequestBody $body The request body
     * @param RetryDeliveriesRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(RetryDeliveriesPostRequestBody $body, ?RetryDeliveriesRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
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
     * @return RetryDeliveriesRequestBuilder
    */
    public function withUrl(string $rawUrl): RetryDeliveriesRequestBuilder {
        return new RetryDeliveriesRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
