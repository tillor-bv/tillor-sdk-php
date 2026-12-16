<?php

namespace Tillor\Generated\Orgs\Item\Scim\Setup;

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
 * Builds and executes requests for operations under /orgs/{organizationId}/scim/setup
*/
class SetupRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new SetupRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/scim/setup');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * The last setup run while it runs and for an hour after it finished, with a read-only token to follow it. Null when there is none.
     * @param SetupRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SetupGetResponse|null>
     * @throws Exception
    */
    public function get(?SetupRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [SetupGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Starts a background run that creates the Entra enterprise app, configures provisioning and pushes groups, with the admin's delegated Microsoft Graph token. Returns the run with a read-only token to follow it over Trigger.dev realtime.
     * @param SetupPostRequestBody $body The request body
     * @param SetupRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<SetupPostResponse|null>
     * @throws Exception
    */
    public function post(SetupPostRequestBody $body, ?SetupRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [SetupPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * The last setup run while it runs and for an hour after it finished, with a read-only token to follow it. Null when there is none.
     * @param SetupRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?SetupRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Starts a background run that creates the Entra enterprise app, configures provisioning and pushes groups, with the admin's delegated Microsoft Graph token. Returns the run with a read-only token to follow it over Trigger.dev realtime.
     * @param SetupPostRequestBody $body The request body
     * @param SetupRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(SetupPostRequestBody $body, ?SetupRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return SetupRequestBuilder
    */
    public function withUrl(string $rawUrl): SetupRequestBuilder {
        return new SetupRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
