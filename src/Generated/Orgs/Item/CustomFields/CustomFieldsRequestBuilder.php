<?php

namespace Tillor\Generated\Orgs\Item\CustomFields;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\CustomFields\Definitions\DefinitionsRequestBuilder;
use Tillor\Generated\Orgs\Item\CustomFields\Enums\EnumsRequestBuilder;
use Tillor\Generated\Orgs\Item\CustomFields\References\ReferencesRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/custom-fields
*/
class CustomFieldsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The definitions property
    */
    public function definitions(): DefinitionsRequestBuilder {
        return new DefinitionsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The enums property
    */
    public function enums(): EnumsRequestBuilder {
        return new EnumsRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The references property
    */
    public function references(): ReferencesRequestBuilder {
        return new ReferencesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new CustomFieldsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/custom-fields');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
