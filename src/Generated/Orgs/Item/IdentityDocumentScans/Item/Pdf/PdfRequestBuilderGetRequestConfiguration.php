<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Pdf;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PdfRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PdfRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PdfRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PdfRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PdfRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PdfRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PdfRequestBuilderGetQueryParameters.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
     * @return PdfRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $escapedInclude = null): PdfRequestBuilderGetQueryParameters {
        return new PdfRequestBuilderGetQueryParameters($escapedInclude);
    }

}
