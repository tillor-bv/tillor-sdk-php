<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Returns one mandate agreement, optionally with its customer, mandate or document.
*/
class AgreementItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new AgreementItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
