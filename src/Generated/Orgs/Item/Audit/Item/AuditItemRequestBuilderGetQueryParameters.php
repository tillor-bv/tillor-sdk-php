<?php

namespace Tillor\Generated\Orgs\Item\Audit\Item;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * Gets a specific audit log by its ID with optional includes. Needs `audit-logs:read`, or read access to an entity the entry belongs to (a customer, invoice, visible task, …).
*/
class AuditItemRequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("include")
     * @var array<GetIncludeQueryParameterType> $escapedInclude 
    */
    public array $escapedInclude;
    
    /**
     * Instantiates a new AuditItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetIncludeQueryParameterType>|null $escapedInclude 
    */
    public function __construct(?array $escapedInclude = null) {
        $this->escapedInclude = $escapedInclude?? [];
    }

}
