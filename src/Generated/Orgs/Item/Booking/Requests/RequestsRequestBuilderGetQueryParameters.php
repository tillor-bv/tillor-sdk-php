<?php

namespace Tillor\Generated\Orgs\Item\Booking\Requests;

/**
 * Reservations that came in through the website, newest first; filter by status to see open requests.
*/
class RequestsRequestBuilderGetQueryParameters 
{
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * Instantiates a new RequestsRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $limit 
     * @param GetStatusQueryParameterType|null $status 
    */
    public function __construct(?int $limit = null, ?GetStatusQueryParameterType $status = null) {
        $this->limit = $limit;
        $this->status = $status;
    }

}
