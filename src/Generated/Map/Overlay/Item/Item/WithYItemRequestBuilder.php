<?php

namespace Tillor\Generated\Map\Overlay\Item\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Map\Overlay\Item\Item\Item\WithZItemRequestBuilder;

/**
 * Builds and executes requests for operations under /map/overlay/{x}/{y}
*/
class WithYItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.map.overlay.item.item.item collection
     * @param string $z Unique identifier of the item
     * @return WithZItemRequestBuilder
    */
    public function byZ(string $z): WithZItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['z'] = $z;
        return new WithZItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new WithYItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/map/overlay/{x}/{y}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
