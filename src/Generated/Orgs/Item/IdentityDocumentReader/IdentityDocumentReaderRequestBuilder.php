<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentReader;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Tillor\Generated\Orgs\Item\IdentityDocumentReader\Authority\AuthorityRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentReader\Certificates\CertificatesRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentReader\Connection\ConnectionRequestBuilder;
use Tillor\Generated\Orgs\Item\IdentityDocumentReader\WebCertificates\WebCertificatesRequestBuilder;

/**
 * Builds and executes requests for operations under /orgs/{organizationId}/identity-document-reader
*/
class IdentityDocumentReaderRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The authority property
    */
    public function authority(): AuthorityRequestBuilder {
        return new AuthorityRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The certificates property
    */
    public function certificates(): CertificatesRequestBuilder {
        return new CertificatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The connection property
    */
    public function connection(): ConnectionRequestBuilder {
        return new ConnectionRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The webCertificates property
    */
    public function webCertificates(): WebCertificatesRequestBuilder {
        return new WebCertificatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new IdentityDocumentReaderRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/orgs/{organizationId}/identity-document-reader');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
