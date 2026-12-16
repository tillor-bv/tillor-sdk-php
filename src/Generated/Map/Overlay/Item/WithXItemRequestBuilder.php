<?php

namespace Tillor\Generated\Map\Overlay\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Map\Overlay\Item\Item\WithYItemRequestBuilder;

/**
 * Builds and executes requests for operations under /map/overlay/{x}
*/
class WithXItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.map.overlay.item.item collection
     * @param float $y Unique identifier of the item
     * @return WithYItemRequestBuilder
    */
    public function byY(float $y): WithYItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['y'] = $y;
        return new WithYItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WithXItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/map/overlay/{x}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
