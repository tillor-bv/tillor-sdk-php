<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\SelfService;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\NfcTags\Item\SelfService\Blocked\BlockedRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags/{-id}/self-service
*/
class SelfServiceRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The blocked property
    */
    public function blocked(): BlockedRequestBuilder {
        return new BlockedRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new SelfServiceRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags/{%2Did}/self-service');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
