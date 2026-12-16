<?php

namespace Tillor\Generated\Orgs\Item\WalletPass;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\WalletPass\AccessMethods\AccessMethodsRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\Branding\BrandingRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\PublicRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\NfcTags\NfcTagsRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\Status\StatusRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/wallet-pass
*/
class WalletPassRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The accessMethods property
    */
    public function accessMethods(): AccessMethodsRequestBuilder {
        return new AccessMethodsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The branding property
    */
    public function branding(): BrandingRequestBuilder {
        return new BrandingRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The public property
    */
    public function escapedPublic(): PublicRequestBuilder {
        return new PublicRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nfcTags property
    */
    public function nfcTags(): NfcTagsRequestBuilder {
        return new NfcTagsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The status property
    */
    public function status(): StatusRequestBuilder {
        return new StatusRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WalletPassRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/wallet-pass');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
