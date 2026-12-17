<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\AuditLog;
use Tillor\Generated\Models\EventLog;
use Tillor\Generated\Models\Meter;

class OccupationsGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var OccupationsGetResponse_items_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?OccupationsGetResponse_items_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var OccupationsGetResponse_items_extendProduct|null $extendProduct Only in the response when the request has `include=extendProduct`.
    */
    private ?OccupationsGetResponse_items_extendProduct $extendProduct = null;
    
    /**
     * @var string|null $extendProductId The extendProductId property
    */
    private ?string $extendProductId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $invoicedUntil The invoicedUntil property
    */
    private ?DateTime $invoicedUntil = null;
    
    /**
     * @var array<Meter>|null $meters The meters property
    */
    private ?array $meters = null;
    
    /**
     * @var OccupationsGetResponse_items_occupationType|null $occupationType The occupationType property
    */
    private ?OccupationsGetResponse_items_occupationType $occupationType = null;
    
    /**
     * @var DateTime|null $paidUntil The paidUntil property
    */
    private ?DateTime $paidUntil = null;
    
    /**
     * @var float|null $price The price property
    */
    private ?float $price = null;
    
    /**
     * @var OccupationsGetResponse_items_rentPeriod|null $rentPeriod The rentPeriod property
    */
    private ?OccupationsGetResponse_items_rentPeriod $rentPeriod = null;
    
    /**
     * @var OccupationsGetResponse_items_reservation|null $reservation Only in the response when the request has `include=reservation`.
    */
    private ?OccupationsGetResponse_items_reservation $reservation = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var OccupationsGetResponse_items_terrain|null $terrain Only in the response when the request has `include=terrain`.
    */
    private ?OccupationsGetResponse_items_terrain $terrain = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new OccupationsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_items {
        return new OccupationsGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return OccupationsGetResponse_items_customer|null
    */
    public function getCustomer(): ?OccupationsGetResponse_items_customer {
        return $this->customer;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @return array<EventLog>|null
    */
    public function getEventLogs(): ?array {
        return $this->eventLogs;
    }

    /**
     * Gets the extendProduct property value. Only in the response when the request has `include=extendProduct`.
     * @return OccupationsGetResponse_items_extendProduct|null
    */
    public function getExtendProduct(): ?OccupationsGetResponse_items_extendProduct {
        return $this->extendProduct;
    }

    /**
     * Gets the extendProductId property value. The extendProductId property
     * @return string|null
    */
    public function getExtendProductId(): ?string {
        return $this->extendProductId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([OccupationsGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'extendProduct' => fn(ParseNode $n) => $o->setExtendProduct($n->getObjectValue([OccupationsGetResponse_items_extendProduct::class, 'createFromDiscriminatorValue'])),
            'extendProductId' => fn(ParseNode $n) => $o->setExtendProductId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoicedUntil' => fn(ParseNode $n) => $o->setInvoicedUntil($n->getDateTimeValue()),
            'meters' => fn(ParseNode $n) => $o->setMeters($n->getCollectionOfObjectValues([Meter::class, 'createFromDiscriminatorValue'])),
            'occupationType' => fn(ParseNode $n) => $o->setOccupationType($n->getEnumValue(OccupationsGetResponse_items_occupationType::class)),
            'paidUntil' => fn(ParseNode $n) => $o->setPaidUntil($n->getDateTimeValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getFloatValue()),
            'rentPeriod' => fn(ParseNode $n) => $o->setRentPeriod($n->getObjectValue([OccupationsGetResponse_items_rentPeriod::class, 'createFromDiscriminatorValue'])),
            'reservation' => fn(ParseNode $n) => $o->setReservation($n->getObjectValue([OccupationsGetResponse_items_reservation::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'terrain' => fn(ParseNode $n) => $o->setTerrain($n->getObjectValue([OccupationsGetResponse_items_terrain::class, 'createFromDiscriminatorValue'])),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invoicedUntil property value. The invoicedUntil property
     * @return DateTime|null
    */
    public function getInvoicedUntil(): ?DateTime {
        return $this->invoicedUntil;
    }

    /**
     * Gets the meters property value. The meters property
     * @return array<Meter>|null
    */
    public function getMeters(): ?array {
        return $this->meters;
    }

    /**
     * Gets the occupationType property value. The occupationType property
     * @return OccupationsGetResponse_items_occupationType|null
    */
    public function getOccupationType(): ?OccupationsGetResponse_items_occupationType {
        return $this->occupationType;
    }

    /**
     * Gets the paidUntil property value. The paidUntil property
     * @return DateTime|null
    */
    public function getPaidUntil(): ?DateTime {
        return $this->paidUntil;
    }

    /**
     * Gets the price property value. The price property
     * @return float|null
    */
    public function getPrice(): ?float {
        return $this->price;
    }

    /**
     * Gets the rentPeriod property value. The rentPeriod property
     * @return OccupationsGetResponse_items_rentPeriod|null
    */
    public function getRentPeriod(): ?OccupationsGetResponse_items_rentPeriod {
        return $this->rentPeriod;
    }

    /**
     * Gets the reservation property value. Only in the response when the request has `include=reservation`.
     * @return OccupationsGetResponse_items_reservation|null
    */
    public function getReservation(): ?OccupationsGetResponse_items_reservation {
        return $this->reservation;
    }

    /**
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the terrain property value. Only in the response when the request has `include=terrain`.
     * @return OccupationsGetResponse_items_terrain|null
    */
    public function getTerrain(): ?OccupationsGetResponse_items_terrain {
        return $this->terrain;
    }

    /**
     * Gets the terrainId property value. The terrainId property
     * @return string|null
    */
    public function getTerrainId(): ?string {
        return $this->terrainId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeObjectValue('extendProduct', $this->getExtendProduct());
        $writer->writeStringValue('extendProductId', $this->getExtendProductId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('invoicedUntil', $this->getInvoicedUntil());
        $writer->writeCollectionOfObjectValues('meters', $this->getMeters());
        $writer->writeEnumValue('occupationType', $this->getOccupationType());
        $writer->writeDateTimeValue('paidUntil', $this->getPaidUntil());
        $writer->writeFloatValue('price', $this->getPrice());
        $writer->writeObjectValue('rentPeriod', $this->getRentPeriod());
        $writer->writeObjectValue('reservation', $this->getReservation());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeObjectValue('terrain', $this->getTerrain());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param OccupationsGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?OccupationsGetResponse_items_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the extendProduct property value. Only in the response when the request has `include=extendProduct`.
     * @param OccupationsGetResponse_items_extendProduct|null $value Value to set for the extendProduct property.
    */
    public function setExtendProduct(?OccupationsGetResponse_items_extendProduct $value): void {
        $this->extendProduct = $value;
    }

    /**
     * Sets the extendProductId property value. The extendProductId property
     * @param string|null $value Value to set for the extendProductId property.
    */
    public function setExtendProductId(?string $value): void {
        $this->extendProductId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoicedUntil property value. The invoicedUntil property
     * @param DateTime|null $value Value to set for the invoicedUntil property.
    */
    public function setInvoicedUntil(?DateTime $value): void {
        $this->invoicedUntil = $value;
    }

    /**
     * Sets the meters property value. The meters property
     * @param array<Meter>|null $value Value to set for the meters property.
    */
    public function setMeters(?array $value): void {
        $this->meters = $value;
    }

    /**
     * Sets the occupationType property value. The occupationType property
     * @param OccupationsGetResponse_items_occupationType|null $value Value to set for the occupationType property.
    */
    public function setOccupationType(?OccupationsGetResponse_items_occupationType $value): void {
        $this->occupationType = $value;
    }

    /**
     * Sets the paidUntil property value. The paidUntil property
     * @param DateTime|null $value Value to set for the paidUntil property.
    */
    public function setPaidUntil(?DateTime $value): void {
        $this->paidUntil = $value;
    }

    /**
     * Sets the price property value. The price property
     * @param float|null $value Value to set for the price property.
    */
    public function setPrice(?float $value): void {
        $this->price = $value;
    }

    /**
     * Sets the rentPeriod property value. The rentPeriod property
     * @param OccupationsGetResponse_items_rentPeriod|null $value Value to set for the rentPeriod property.
    */
    public function setRentPeriod(?OccupationsGetResponse_items_rentPeriod $value): void {
        $this->rentPeriod = $value;
    }

    /**
     * Sets the reservation property value. Only in the response when the request has `include=reservation`.
     * @param OccupationsGetResponse_items_reservation|null $value Value to set for the reservation property.
    */
    public function setReservation(?OccupationsGetResponse_items_reservation $value): void {
        $this->reservation = $value;
    }

    /**
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the terrain property value. Only in the response when the request has `include=terrain`.
     * @param OccupationsGetResponse_items_terrain|null $value Value to set for the terrain property.
    */
    public function setTerrain(?OccupationsGetResponse_items_terrain $value): void {
        $this->terrain = $value;
    }

    /**
     * Sets the terrainId property value. The terrainId property
     * @param string|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?string $value): void {
        $this->terrainId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
