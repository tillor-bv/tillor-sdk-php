<?php

namespace Tillor\Generated\Orgs\Item\Terminals\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Terminals\Item\Payments\PaymentsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/terminals/{terminalId}
*/
class WithTerminalItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The payments property
    */
    public function payments(): PaymentsRequestBuilder {
        return new PaymentsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithTerminalItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/terminals/{terminalId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
