<?php

namespace Tillor\Generated\Orgs\Item\Vies;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Vies\Validate\ValidateRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/vies
*/
class ViesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The validate property
    */
    public function validate(): ValidateRequestBuilder {
        return new ValidateRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ViesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/vies');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
