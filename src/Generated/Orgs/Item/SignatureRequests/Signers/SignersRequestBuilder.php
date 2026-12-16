<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Signers;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\SignatureRequests\Signers\Item\WithSignerItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/signature-requests/signers
*/
class SignersRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.signatureRequests.signers.item collection
     * @param string $signerId Unique identifier of the item
     * @return WithSignerItemRequestBuilder
    */
    public function bySignerId(string $signerId): WithSignerItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['signerId'] = $signerId;
        return new WithSignerItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new SignersRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/signature-requests/signers');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
