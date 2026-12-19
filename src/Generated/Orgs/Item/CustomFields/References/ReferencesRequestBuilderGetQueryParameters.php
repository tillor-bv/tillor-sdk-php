<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\References;

/**
 * Display names for the records a REFERENCE field points at; a deleted record yields a null label, a record the caller may not read a null label with `restricted: true`.
*/
class ReferencesRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $ids 
    */
    public ?string $ids = null;
    
    /**
     * @var GetTargetQueryParameterType|null $target 
    */
    public ?GetTargetQueryParameterType $target = null;
    
    /**
     * Instantiates a new ReferencesRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $ids 
     * @param GetTargetQueryParameterType|null $target 
    */
    public function __construct(?string $ids = null, ?GetTargetQueryParameterType $target = null) {
        $this->ids = $ids;
        $this->target = $target;
    }

}
