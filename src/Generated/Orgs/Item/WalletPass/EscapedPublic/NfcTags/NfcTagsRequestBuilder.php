<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\NfcTags;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\WalletPass\EscapedPublic\NfcTags\Item\NfcTagsItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/wallet-pass/public/nfc-tags
*/
class NfcTagsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.walletPass.public.nfcTags.item collection
     * @param string $id Unique identifier of the item
     * @return NfcTagsItemRequestBuilder
    */
    public function byId(string $id): NfcTagsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new NfcTagsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new NfcTagsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/wallet-pass/public/nfc-tags');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
