<?php

namespace Tillor\Generated\Orgs\Item\Mandates;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Mandates\Item\WithMandateItemRequestBuilder;
use Tillor\Generated\Orgs\Item\Mandates\SupportedMethods\SupportedMethodsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/mandates
*/
class MandatesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The supportedMethods property
    */
    public function supportedMethods(): SupportedMethodsRequestBuilder {
        return new SupportedMethodsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.mandates.item collection
     * @param string $mandateId Unique identifier of the item
     * @return WithMandateItemRequestBuilder
    */
    public function byMandateId(string $mandateId): WithMandateItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['mandateId'] = $mandateId;
        return new WithMandateItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new MandatesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/mandates');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
