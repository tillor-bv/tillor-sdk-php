<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item\Remind\RemindRequestBuilder;
use Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item\SendToTablet\SendToTabletRequestBuilder;
use Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item\TabletSession\TabletSessionRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/signature-requests/signers/{signerId}
*/
class WithSignerItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The remind property
    */
    public function remind(): RemindRequestBuilder {
        return new RemindRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sendToTablet property
    */
    public function sendToTablet(): SendToTabletRequestBuilder {
        return new SendToTabletRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tabletSession property
    */
    public function tabletSession(): TabletSessionRequestBuilder {
        return new TabletSessionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithSignerItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/signature-requests/signers/{signerId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
