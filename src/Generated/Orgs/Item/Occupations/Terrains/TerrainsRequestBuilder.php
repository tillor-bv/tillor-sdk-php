<?php

namespace Tillor\Generated\Orgs\Item\Occupations\Terrains;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Occupations\Terrains\Item\WithTerrainItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/occupations/terrains
*/
class TerrainsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.occupations.terrains.item collection
     * @param string $terrainId Unique identifier of the item
     * @return WithTerrainItemRequestBuilder
    */
    public function byTerrainId(string $terrainId): WithTerrainItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['terrainId'] = $terrainId;
        return new WithTerrainItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new TerrainsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/occupations/terrains');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
