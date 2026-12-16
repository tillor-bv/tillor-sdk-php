<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Pdf;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Generates a PDF with organization header, extracted metadata, and embedded document images (front, back, portrait when available).
*/
class PdfRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new PdfRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
