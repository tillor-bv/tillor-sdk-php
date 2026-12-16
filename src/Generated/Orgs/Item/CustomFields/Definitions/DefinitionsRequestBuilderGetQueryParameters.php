<?php

namespace Tillor\Generated\Orgs\Item\CustomFields\Definitions;

/**
 * Lists the organization's custom field definitions, ordered per entity by position.
*/
class DefinitionsRequestBuilderGetQueryParameters 
{
    /**
     * @var GetEntityQueryParameterType|null $entity 
    */
    public ?GetEntityQueryParameterType $entity = null;
    
    /**
     * @var GetScopeQueryParameterType|null $scope 
    */
    public ?GetScopeQueryParameterType $scope = null;
    
    /**
     * Instantiates a new DefinitionsRequestBuilderGetQueryParameters and sets the default values.
     * @param GetEntityQueryParameterType|null $entity 
     * @param GetScopeQueryParameterType|null $scope 
    */
    public function __construct(?GetEntityQueryParameterType $entity = null, ?GetScopeQueryParameterType $scope = null) {
        $this->entity = $entity;
        $this->scope = $scope;
    }

}
