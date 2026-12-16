<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader\Authority;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\IdentityDocumentReader\Authority\Replace\ReplaceRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/identity-document-reader/authority
*/
class AuthorityRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The replace property
    */
    public function replace(): ReplaceRequestBuilder {
        return new ReplaceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AuthorityRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/identity-document-reader/authority');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
