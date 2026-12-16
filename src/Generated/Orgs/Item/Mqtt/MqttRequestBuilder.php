<?php

namespace Tillor\Generated\Orgs\Item\Mqtt;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Mqtt\Credentials\CredentialsRequestBuilder;
use Tillor\Generated\Orgs\Item\Mqtt\StaticCredentials\StaticCredentialsRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/mqtt
*/
class MqttRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The credentials property
    */
    public function credentials(): CredentialsRequestBuilder {
        return new CredentialsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The staticCredentials property
    */
    public function staticCredentials(): StaticCredentialsRequestBuilder {
        return new StaticCredentialsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new MqttRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/mqtt');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
