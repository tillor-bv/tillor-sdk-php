<?php

namespace Tillor\Generated\Orgs\Item\Integrations\Voys;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Integrations\Voys\Accounts\AccountsRequestBuilder;
use Tillor\Generated\Orgs\Item\Integrations\Voys\Phonebook\PhonebookRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/integrations/voys
*/
class VoysRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The accounts property
    */
    public function accounts(): AccountsRequestBuilder {
        return new AccountsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The phonebook property
    */
    public function phonebook(): PhonebookRequestBuilder {
        return new PhonebookRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new VoysRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/integrations/voys');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
