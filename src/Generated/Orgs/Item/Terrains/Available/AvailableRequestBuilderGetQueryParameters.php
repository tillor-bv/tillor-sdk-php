<?php

namespace Tillor\Generated\Orgs\Item\Terrains\Available;

use DateTime;

/**
 * Lists terrains without occupation and without an active reservation that overlaps the stay. The stay is checkIn to checkOut (open-ended without checkOut); without checkIn it is tonight, today to tomorrow. Set includeOccupied=true to also return occupied terrains, includeReserved=true to ignore reservations, and bookable=true to limit to bookable terrains only.
*/
class AvailableRequestBuilderGetQueryParameters 
{
    /**
     * @var bool|null $bookable 
    */
    public ?bool $bookable = null;
    
    /**
     * @var DateTime|null $checkIn 
    */
    public ?DateTime $checkIn = null;
    
    /**
     * @var DateTime|null $checkOut 
    */
    public ?DateTime $checkOut = null;
    
    /**
     * @var string|null $excludeReservationId 
    */
    public ?string $excludeReservationId = null;
    
    /**
     * @var bool|null $includeOccupied 
    */
    public ?bool $includeOccupied = null;
    
    /**
     * @var bool|null $includeReserved 
    */
    public ?bool $includeReserved = null;
    
    /**
     * Instantiates a new AvailableRequestBuilderGetQueryParameters and sets the default values.
     * @param bool|null $bookable 
     * @param DateTime|null $checkIn 
     * @param DateTime|null $checkOut 
     * @param string|null $excludeReservationId 
     * @param bool|null $includeOccupied 
     * @param bool|null $includeReserved 
    */
    public function __construct(?bool $bookable = null, ?DateTime $checkIn = null, ?DateTime $checkOut = null, ?string $excludeReservationId = null, ?bool $includeOccupied = null, ?bool $includeReserved = null) {
        $this->bookable = $bookable;
        $this->checkIn = $checkIn;
        $this->checkOut = $checkOut;
        $this->excludeReservationId = $excludeReservationId;
        $this->includeOccupied = $includeOccupied;
        $this->includeReserved = $includeReserved;
    }

}
