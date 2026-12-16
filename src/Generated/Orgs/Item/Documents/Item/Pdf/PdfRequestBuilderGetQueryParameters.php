<?php

namespace Tillor\Generated\Orgs\Item\Documents\Item\Pdf;

/**
 * Retrieves a document preview PDF by its ID.
*/
class PdfRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $iframe 
    */
    public ?bool $iframe = null;
    
    /**
     * Instantiates a new PdfRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $iframe 
    */
    public function __construct(?bool $iframe = null) {
        $this->iframe = $iframe;
    }

}
