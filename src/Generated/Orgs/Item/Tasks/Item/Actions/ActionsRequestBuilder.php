<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Actions;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Tasks\Item\Actions\Item\WithActionItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/tasks/{-id}/actions
*/
class ActionsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.tasks.item.actions.item collection
     * @param string $actionId Unique identifier of the item
     * @return WithActionItemRequestBuilder
    */
    public function byActionId(string $actionId): WithActionItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['actionId'] = $actionId;
        return new WithActionItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new ActionsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/tasks/{%2Did}/actions');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
