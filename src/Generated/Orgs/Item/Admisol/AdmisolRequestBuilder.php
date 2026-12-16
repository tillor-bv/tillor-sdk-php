<?php

namespace Tillor\Generated\Orgs\Item\Admisol;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Admisol\CustOpenDocs\CustOpenDocsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/admisol
*/
class AdmisolRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The custOpenDocs property
    */
    public function custOpenDocs(): CustOpenDocsRequestBuilder {
        return new CustOpenDocsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AdmisolRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/admisol');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
