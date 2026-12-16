<?php

namespace Tillor\Generated\Orgs\Item\Booking\Requests\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Booking\Requests\Item\CancellationRequest\CancellationRequestRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Requests\Item\Confirm\ConfirmRequestBuilder;
use Tillor\Generated\Orgs\Item\Booking\Requests\Item\Decline\DeclineRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/booking/requests/{id}
*/
class RequestsItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The cancellationRequest property
    */
    public function cancellationRequest(): CancellationRequestRequestBuilder {
        return new CancellationRequestRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The confirm property
    */
    public function confirm(): ConfirmRequestBuilder {
        return new ConfirmRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The decline property
    */
    public function decline(): DeclineRequestBuilder {
        return new DeclineRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new RequestsItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/booking/requests/{id}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
