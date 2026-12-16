<?php

namespace Tillor\Generated\Orgs\Item\Audit\Entries;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Audit\Entries\Item\WithAuditLogItemRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/audit/entries
*/
class EntriesRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Gets an item from the Tillor/Generated.orgs.item.audit.entries.item collection
     * @param string $auditLogId Unique identifier of the item
     * @return WithAuditLogItemRequestBuilder
    */
    public function byAuditLogId(string $auditLogId): WithAuditLogItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['auditLogId'] = $auditLogId;
        return new WithAuditLogItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new EntriesRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/audit/entries');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
