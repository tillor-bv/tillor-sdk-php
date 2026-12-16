<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\AccessMethods\AccessMethodsRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\NfcTags\NfcTagsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/wallet-pass/public
*/
class PublicRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The accessMethods property
    */
    public function accessMethods(): AccessMethodsRequestBuilder {
        return new AccessMethodsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nfcTags property
    */
    public function nfcTags(): NfcTagsRequestBuilder {
        return new NfcTagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new PublicRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/wallet-pass/public');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
