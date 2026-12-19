<?php

namespace Tillor\Generated\Orgs\Item\ConnectorDeviceKeys;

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
use Tillor\Generated\Orgs\Item\ConnectorDeviceKeys\Item\ConnectorDeviceKeysItemRequestBuilder;
use Tillor\Generated\Orgs\Item\ConnectorDeviceKeys\Overview\OverviewRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/connector-device-keys
*/
class ConnectorDeviceKeysRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The overview property
    */
    public function overview(): OverviewRequestBuilder {
        return new OverviewRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.connectorDeviceKeys.item collection
     * @param string $id Unique identifier of the item
     * @return ConnectorDeviceKeysItemRequestBuilder
    */
    public function byId(string $id): ConnectorDeviceKeysItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new ConnectorDeviceKeysItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ConnectorDeviceKeysRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/connector-device-keys');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * The connector keys adopted in this organization, revoked ones included, oldest first. Requires organization:memberships:write.
     * @param ConnectorDeviceKeysRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<array<ConnectorDeviceKeys>|null>
     * @throws Exception
    */
    public function get(?ConnectorDeviceKeysRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendCollectionAsync($requestInfo, [ConnectorDeviceKeys::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Adopts the public key a connector generated after checking it against the fingerprint the connector logged at boot and its enrollment proof: the key's ML-DSA-65 signature over `tillor-connector-enroll-v2`, this organization's id and the fingerprint, one per line (`GET /identity` on the device, or `connector.pub`). The connector then acts as its own system user with `connector:sync` in this organization only. 400 when the fingerprint does not match or the proof was not signed for this organization, 409 when the key was adopted before. Requires organization:memberships:write.
     * @param ConnectorDeviceKeysPostRequestBody $body The request body
     * @param ConnectorDeviceKeysRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ConnectorDeviceKeysPostResponse|null>
     * @throws Exception
    */
    public function post(ConnectorDeviceKeysPostRequestBody $body, ?ConnectorDeviceKeysRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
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
        return $this->requestAdapter->sendAsync($requestInfo, [ConnectorDeviceKeysPostResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * The connector keys adopted in this organization, revoked ones included, oldest first. Requires organization:memberships:write.
     * @param ConnectorDeviceKeysRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ConnectorDeviceKeysRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Adopts the public key a connector generated after checking it against the fingerprint the connector logged at boot and its enrollment proof: the key's ML-DSA-65 signature over `tillor-connector-enroll-v2`, this organization's id and the fingerprint, one per line (`GET /identity` on the device, or `connector.pub`). The connector then acts as its own system user with `connector:sync` in this organization only. 400 when the fingerprint does not match or the proof was not signed for this organization, 409 when the key was adopted before. Requires organization:memberships:write.
     * @param ConnectorDeviceKeysPostRequestBody $body The request body
     * @param ConnectorDeviceKeysRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(ConnectorDeviceKeysPostRequestBody $body, ?ConnectorDeviceKeysRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return ConnectorDeviceKeysRequestBuilder
    */
    public function withUrl(string $rawUrl): ConnectorDeviceKeysRequestBuilder {
        return new ConnectorDeviceKeysRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
