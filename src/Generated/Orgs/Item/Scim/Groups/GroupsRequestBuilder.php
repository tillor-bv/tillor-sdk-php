<?php

namespace Tillor\Generated\Orgs\Item\Scim\Groups;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Scim\Groups\Details\DetailsRequestBuilder;
use Tillor\Generated\Orgs\Item\Scim\Groups\Item\GroupsItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/scim/groups
*/
class GroupsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The details property
    */
    public function details(): DetailsRequestBuilder {
        return new DetailsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Gets an item from the Tillor/Generated.orgs.item.scim.groups.item collection
     * @param string $id Unique identifier of the item
     * @return GroupsItemRequestBuilder
    */
    public function byId(string $id): GroupsItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['id'] = $id;
        return new GroupsItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new GroupsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/scim/groups');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
