<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\Branding;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\WalletPass\Branding\HeroPng\HeroPngRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\Branding\LogoPng\LogoPngRequestBuilder;
use Tillor\Generated\Orgs\Item\WalletPass\Branding\NfcTagHeroPng\NfcTagHeroPngRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/wallet-pass/branding
*/
class BrandingRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The heroPng property
    */
    public function heroPng(): HeroPngRequestBuilder {
        return new HeroPngRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The logoPng property
    */
    public function logoPng(): LogoPngRequestBuilder {
        return new LogoPngRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The nfcTagHeroPng property
    */
    public function nfcTagHeroPng(): NfcTagHeroPngRequestBuilder {
        return new NfcTagHeroPngRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new BrandingRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/wallet-pass/branding');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
