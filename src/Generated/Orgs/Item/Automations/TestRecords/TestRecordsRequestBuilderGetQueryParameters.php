<?php

namespace Tillor\Generated\Orgs\Item\Automations\TestRecords;

/**
 * Finds records of one kind the trigger hands to a flow, to test the flow with. Needs automations:write.
*/
class TestRecordsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $eventKey 
    */
    public ?string $eventKey = null;
    
    /**
     * @var string|null $query 
    */
    public ?string $query = null;
    
    /**
     * @var string|null $root 
    */
    public ?string $root = null;
    
    /**
     * Instantiates a new TestRecordsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $eventKey 
     * @param string|null $query 
     * @param string|null $root 
    */
    public function __construct(?string $eventKey = null, ?string $query = null, ?string $root = null) {
        $this->eventKey = $eventKey;
        $this->query = $query;
        $this->root = $root;
    }

}
