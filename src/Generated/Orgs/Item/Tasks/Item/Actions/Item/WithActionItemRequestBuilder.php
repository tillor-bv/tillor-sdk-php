<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Actions\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Tasks\Item\Actions\Item\Choose\ChooseRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/tasks/{-id}/actions/{actionId}
*/
class WithActionItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The choose property
    */
    public function choose(): ChooseRequestBuilder {
        return new ChooseRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithActionItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/tasks/{%2Did}/actions/{actionId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
