<?php

namespace Tillor\Generated\Orgs\Item\Post;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\Post\RegisteredQuote\RegisteredQuoteRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/post
*/
class PostRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The registeredQuote property
    */
    public function registeredQuote(): RegisteredQuoteRequestBuilder {
        return new RegisteredQuoteRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new PostRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/post');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
