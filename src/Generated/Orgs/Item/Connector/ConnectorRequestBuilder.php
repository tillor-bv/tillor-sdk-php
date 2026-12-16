<?php

namespace Tillor\Generated\Orgs\Item\Connector;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Connector\Credentials\CredentialsRequestBuilder;
use Tillor\Generated\Orgs\Item\Connector\PendingPush\PendingPushRequestBuilder;
use Tillor\Generated\Orgs\Item\Connector\ResetCache\ResetCacheRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/connector
*/
class ConnectorRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The credentials property
    */
    public function credentials(): CredentialsRequestBuilder {
        return new CredentialsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The pendingPush property
    */
    public function pendingPush(): PendingPushRequestBuilder {
        return new PendingPushRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The resetCache property
    */
    public function resetCache(): ResetCacheRequestBuilder {
        return new ResetCacheRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new ConnectorRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/connector');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
