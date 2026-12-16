<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Item\Subtasks;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Tasks\Item\Subtasks\Reorder\ReorderRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/tasks/{-id}/subtasks
*/
class SubtasksRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The reorder property
    */
    public function reorder(): ReorderRequestBuilder {
        return new ReorderRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new SubtasksRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/tasks/{%2Did}/subtasks');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
