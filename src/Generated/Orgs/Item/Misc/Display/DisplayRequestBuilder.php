<?php

namespace Tillor\Generated\Orgs\Item\Misc\Display;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Misc\Display\Current\CurrentRequestBuilder;
use Tillor\Generated\Orgs\Item\Misc\Display\SendImage\SendImageRequestBuilder;
use Tillor\Generated\Orgs\Item\Misc\Display\SendPdf\SendPdfRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/misc/display
*/
class DisplayRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The current property
    */
    public function current(): CurrentRequestBuilder {
        return new CurrentRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendImage property
    */
    public function sendImage(): SendImageRequestBuilder {
        return new SendImageRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendPdf property
    */
    public function sendPdf(): SendPdfRequestBuilder {
        return new SendPdfRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new DisplayRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/misc/display');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
