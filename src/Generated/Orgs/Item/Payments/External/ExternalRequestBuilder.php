<?php

namespace Tillor\Generated\Orgs\Item\Payments\External;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Payments\External\Item\WithExternalItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/payments/external
*/
class ExternalRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.payments.external.item collection
     * @param string $externalId Unique identifier of the item
     * @return WithExternalItemRequestBuilder
    */
    public function byExternalId(string $externalId): WithExternalItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['externalId'] = $externalId;
        return new WithExternalItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ExternalRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/payments/external');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
