<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\ByUid;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\NfcTags\ByUid\Item\WithUItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/nfc-tags/by-uid
*/
class ByUidRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.nfcTags.byUid.item collection
     * @param string $uid Unique identifier of the item
     * @return WithUItemRequestBuilder
    */
    public function byUid(string $uid): WithUItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['uid'] = $uid;
        return new WithUItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ByUidRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/nfc-tags/by-uid');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
