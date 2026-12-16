<?php

namespace Tillor\Generated\Orgs\Item\ControllerStarts;

/**
 * Lists the starts of machines and showers that charge per start, from QR payments and NFC tag taps, newest first. Without a status filter, checkouts nobody paid (UNPAID) are left out. `summary` counts started and failed starts and their revenue over the same period, controllers and sources. Starts of a deleted controller have `controller: null` and are left out when filtering on `controllerId` or `paymentPointId`.
*/
class ControllerStartsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $controllerId 
    */
    public ?string $controllerId = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $occurredAt 
    */
    public ?string $occurredAt = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $paymentPointId 
    */
    public ?string $paymentPointId = null;
    
    /**
     * @var GetSortByQueryParameterType|null $sortBy 
    */
    public ?GetSortByQueryParameterType $sortBy = null;
    
    /**
     * @var GetSortDirQueryParameterType|null $sortDir 
    */
    public ?GetSortDirQueryParameterType $sortDir = null;
    
    /**
     * @var string|null $source 
    */
    public ?string $source = null;
    
    /**
     * @var string|null $status 
    */
    public ?string $status = null;
    
    /**
     * Instantiates a new ControllerStartsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $controllerId 
     * @param int|null $limit 
     * @param string|null $occurredAt 
     * @param int|null $page 
     * @param string|null $paymentPointId 
     * @param GetSortByQueryParameterType|null $sortBy 
     * @param GetSortDirQueryParameterType|null $sortDir 
     * @param string|null $source 
     * @param string|null $status 
    */
    public function __construct(?string $controllerId = null, ?int $limit = null, ?string $occurredAt = null, ?int $page = null, ?string $paymentPointId = null, ?GetSortByQueryParameterType $sortBy = null, ?GetSortDirQueryParameterType $sortDir = null, ?string $source = null, ?string $status = null) {
        $this->controllerId = $controllerId;
        $this->limit = $limit;
        $this->occurredAt = $occurredAt;
        $this->page = $page;
        $this->paymentPointId = $paymentPointId;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
        $this->source = $source;
        $this->status = $status;
    }

}
