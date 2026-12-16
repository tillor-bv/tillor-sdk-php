<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\AmperageWarnings;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Meters\Item\AmperageWarnings\Reset\ResetRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/meters/{meterId}/amperage-warnings
*/
class AmperageWarningsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The reset property
    */
    public function reset(): ResetRequestBuilder {
        return new ResetRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AmperageWarningsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/meters/{meterId}/amperage-warnings');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
