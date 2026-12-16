<?php

namespace Tillor\Generated\Orgs\Item\Search;

/**
 * Searches across multiple resources.
*/
class SearchRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $data 
    */
    public ?bool $data = null;
    
    /**
     * @var array<GetIndexesQueryParameterType> $indexes 
    */
    public array $indexes;
    
    /**
     * @var float|null $limit 
    */
    public ?float $limit = null;
    
    /**
     * @var string|null $limits 
    */
    public ?string $limits = null;
    
    /**
     * @var string|null $query 
    */
    public ?string $query = null;
    
    /**
     * @var float|null $skip 
    */
    public ?float $skip = null;
    
    /**
     * Instantiates a new SearchRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $data 
     * @param array<GetIndexesQueryParameterType>|null $indexes 
     * @param float|null $limit 
     * @param string|null $limits 
     * @param string|null $query 
     * @param float|null $skip 
    */
    public function __construct(?bool $data = null, ?array $indexes = null, ?float $limit = null, ?string $limits = null, ?string $query = null, ?float $skip = null) {
        $this->data = $data;
        $this->indexes = $indexes?? [];
        $this->limit = $limit;
        $this->limits = $limits;
        $this->query = $query;
        $this->skip = $skip;
    }

}
