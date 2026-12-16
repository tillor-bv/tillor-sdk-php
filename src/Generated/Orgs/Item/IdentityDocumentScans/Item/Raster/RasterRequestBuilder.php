<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Raster;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Raster\Item\WithKindItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/identity-document-scans/{id}/raster
*/
class RasterRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.identityDocumentScans.item.raster.item collection
     * @param string $kind Unique identifier of the item
     * @return WithKindItemRequestBuilder
    */
    public function byKind(string $kind): WithKindItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['kind'] = $kind;
        return new WithKindItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new RasterRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/identity-document-scans/{id}/raster');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
