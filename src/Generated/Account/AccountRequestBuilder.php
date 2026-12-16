<?php

namespace Tillor\Generated\Account;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Account\Me\MeRequestBuilder;
use Tillor\Generated\Account\RevokeSession\RevokeSessionRequestBuilder;
use Tillor\Generated\Account\Sessions\SessionsRequestBuilder;
use Tillor\Generated\Account\Settings\SettingsRequestBuilder;
use Tillor\Generated\Account\UpdateLocale\UpdateLocaleRequestBuilder;
use Tillor\Generated\Account\UpdatePhone\UpdatePhoneRequestBuilder;
use Tillor\Generated\Account\User\UserRequestBuilder;

/**
 * Builds and executes requests for operations under /account
*/
class AccountRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The me property
    */
    public function me(): MeRequestBuilder {
        return new MeRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The revokeSession property
    */
    public function revokeSession(): RevokeSessionRequestBuilder {
        return new RevokeSessionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The sessions property
    */
    public function sessions(): SessionsRequestBuilder {
        return new SessionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The settings property
    */
    public function settings(): SettingsRequestBuilder {
        return new SettingsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The updateLocale property
    */
    public function updateLocale(): UpdateLocaleRequestBuilder {
        return new UpdateLocaleRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The updatePhone property
    */
    public function updatePhone(): UpdatePhoneRequestBuilder {
        return new UpdatePhoneRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The user property
    */
    public function user(): UserRequestBuilder {
        return new UserRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new AccountRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/account');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
