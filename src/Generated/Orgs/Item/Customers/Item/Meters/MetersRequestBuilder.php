<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Meters;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Customers\Item\Meters\Item\WithMeterItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/customers/{customer-id}/meters
*/
class MetersRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.customers.item.meters.item collection
     * @param string $meterId Unique identifier of the item
     * @return WithMeterItemRequestBuilder
    */
    public function byMeterId(string $meterId): WithMeterItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['meterId'] = $meterId;
        return new WithMeterItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new MetersRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/customers/{customer%2Did}/meters');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
