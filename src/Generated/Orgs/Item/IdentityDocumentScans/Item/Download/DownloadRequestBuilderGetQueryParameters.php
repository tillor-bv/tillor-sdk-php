<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\Download;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Downloads all decrypted files for an identity document scan as a ZIP archive.
*/
class DownloadRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new DownloadRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
