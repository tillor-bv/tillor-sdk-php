<?php

namespace Tillor\Generated\Orgs\Item\Audit\Entries\Item;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Audit\Entries\Item\Integrity\IntegrityRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/audit/entries/{auditLogId}
*/
class WithAuditLogItemRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The integrity property
    */
    public function integrity(): IntegrityRequestBuilder {
        return new IntegrityRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new WithAuditLogItemRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/audit/entries/{auditLogId}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
