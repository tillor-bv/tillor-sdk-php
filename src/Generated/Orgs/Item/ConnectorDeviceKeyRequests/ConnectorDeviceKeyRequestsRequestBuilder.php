<?php

namespace Tillor\Generated\Orgs\Item\ConnectorDeviceKeyRequests;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\ConnectorDeviceKeyRequests\Item\ConnectorDeviceKeyRequestsItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/connector-device-key-requests
*/
class ConnectorDeviceKeyRequestsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.connectorDeviceKeyRequests.item collection
     * @param string $id Unique identifier of the item
     * @return ConnectorDeviceKeyRequestsItemRequestBuilder
    */
    public function byId(string $id): ConnectorDeviceKeyRequestsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new ConnectorDeviceKeyRequestsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ConnectorDeviceKeyRequestsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/connector-device-key-requests');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
