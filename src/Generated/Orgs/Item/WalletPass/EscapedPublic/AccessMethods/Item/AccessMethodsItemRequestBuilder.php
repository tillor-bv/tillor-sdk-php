<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Psr\Http\Message\StreamInterface;
use Tillor\Generated\Models\ConflictError;
use Tillor\Generated\Models\TillorError;
use Tillor\Generated\Models\TooManyRequestsError;
use Tillor\Generated\Models\UnprocessableContentError;
use Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item\Google\GoogleRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\Item\Installed\InstalledRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/wallet-pass/public/access-methods/{id}
*/
class AccessMethodsItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The google property
    */
    public function google(): GoogleRequestBuilder {
        return new GoogleRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The installed property
    */
    public function installed(): InstalledRequestBuilder {
        return new InstalledRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AccessMethodsItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/wallet-pass/public/access-methods/{id}?v={v}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Issues a signed .pkpass when the query parameter v contains a valid personal-view token.
     * @param AccessMethodsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<StreamInterface|null>
     * @throws Exception
    */
    public function get(?AccessMethodsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        /** @var Promise<StreamInterface|null> $result */
        $result = $this->requestAdapter->sendPrimitiveAsync($requestInfo, StreamInterface::class, $errorMappings);
        return $result;
    }

    /**
     * Issues a signed .pkpass when the query parameter v contains a valid personal-view token.
     * @param AccessMethodsItemRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?AccessMethodsItemRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
        $requestInfo->tryAddHeader('Accept', "application/octet-stream, application/json");
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return AccessMethodsItemRequestBuilder
    */
    public function withUrl(string $rawUrl): AccessMethodsItemRequestBuilder {
        return new AccessMethodsItemRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
