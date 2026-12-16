<?php

namespace Tillor\Generated\Map\Overlay;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Map\Overlay\Item\WithXItemRequestBuilder;

/**
 * Builds and executes requests for operations under /map/overlay
*/
class OverlayRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.map.overlay.item collection
     * @param float $x Unique identifier of the item
     * @return WithXItemRequestBuilder
    */
    public function byX(float $x): WithXItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['x'] = $x;
        return new WithXItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new OverlayRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/map/overlay');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
