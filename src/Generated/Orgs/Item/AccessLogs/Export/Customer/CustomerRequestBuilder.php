<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Export\Customer;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\AccessLogs\Export\Customer\Item\WithCustomerItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/access-logs/export/customer
*/
class CustomerRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.accessLogs.export.customer.item collection
     * @param string $customerId Unique identifier of the item
     * @return WithCustomerItemRequestBuilder
    */
    public function byCustomerId(string $customerId): WithCustomerItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['customerId'] = $customerId;
        return new WithCustomerItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new CustomerRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/access-logs/export/customer');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
