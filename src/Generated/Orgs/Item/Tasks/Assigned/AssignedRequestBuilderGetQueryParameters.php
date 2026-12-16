<?php

namespace Tillor\Generated\Orgs\Item\Tasks\Assigned;

/**
 * Lists tasks assigned to the current user, ordered by their personal order. `openOnly` leaves out completed tasks, `limit` returns only the first ones.
*/
class AssignedRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $assigneeId 
    */
    public ?string $assigneeId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var bool|null $openOnly 
    */
    public ?bool $openOnly = null;
    
    /**
     * Instantiates a new AssignedRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $assigneeId 
     * @param int|null $limit 
     * @param bool|null $openOnly 
    */
    public function __construct(?string $assigneeId = null, ?int $limit = null, ?bool $openOnly = null) {
        $this->assigneeId = $assigneeId;
        $this->limit = $limit;
        $this->openOnly = $openOnly;
    }

}
