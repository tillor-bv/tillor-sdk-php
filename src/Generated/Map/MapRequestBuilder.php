<?php

namespace Tillor\Generated\Map;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Map\Overlay\OverlayRequestBuilder;
use Tillor\Generated\Map\Tiles\TilesRequestBuilder;

/**
 * Builds and executes requests for operations under /map
*/
class MapRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The overlay property
    */
    public function overlay(): OverlayRequestBuilder {
        return new OverlayRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The tiles property
    */
    public function tiles(): TilesRequestBuilder {
        return new TilesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new MapRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/map');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
