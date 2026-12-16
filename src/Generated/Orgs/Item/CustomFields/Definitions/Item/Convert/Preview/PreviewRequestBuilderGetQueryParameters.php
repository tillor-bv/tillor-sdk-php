<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions\Item\Convert\Preview;

/**
 * Counts how the stored values would convert to another type, groups the values that would not, and lists the fields whose conditions read this one. Writes nothing.
*/
class PreviewRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $createEnumFromValues 
    */
    public ?bool $createEnumFromValues = null;
    
    /**
     * @var string|null $enumId 
    */
    public ?string $enumId = null;
    
    /**
     * @var string|null $memberPath 
    */
    public ?string $memberPath = null;
    
    /**
     * @var GetTypeQueryParameterType|null $type 
    */
    public ?GetTypeQueryParameterType $type = null;
    
    /**
     * Instantiates a new PreviewRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $createEnumFromValues 
     * @param string|null $enumId 
     * @param string|null $memberPath 
     * @param GetTypeQueryParameterType|null $type 
    */
    public function __construct(?bool $createEnumFromValues = null, ?string $enumId = null, ?string $memberPath = null, ?GetTypeQueryParameterType $type = null) {
        $this->createEnumFromValues = $createEnumFromValues;
        $this->enumId = $enumId;
        $this->memberPath = $memberPath;
        $this->type = $type;
    }

}
