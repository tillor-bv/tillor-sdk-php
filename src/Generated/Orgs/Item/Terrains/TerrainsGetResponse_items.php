<?php

namespace Tillor\Generated\Orgs\Item\Terrains;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\AuditLog;
use Tillor\Generated\Models\Comment;
use Tillor\Generated\Models\EventLog;
use Tillor\Generated\Models\MeterWithLastReading;
use Tillor\Generated\Models\OccupationWithCustomer;
use Tillor\Generated\Models\Reservation;
use Tillor\Generated\Models\Task;
use Tillor\Generated\Models\Thermostat;

class TerrainsGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var bool|null $bookable The bookable property
    */
    private ?bool $bookable = null;
    
    /**
     * @var array<Comment>|null $comments Only in the response when the request has `include=comments`.
    */
    private ?array $comments = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var TerrainsGetResponse_items_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?TerrainsGetResponse_items_customer $customer = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var TerrainsGetResponse_items_geoJson|null $geoJson The geoJson property
    */
    private ?TerrainsGetResponse_items_geoJson $geoJson = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<TerrainsGetResponse_items_meterCabinets>|null $meterCabinets Only in the response when the request has `include=meterCabinets`.
    */
    private ?array $meterCabinets = null;
    
    /**
     * @var array<MeterWithLastReading>|null $meters Only in the response when the request has `include=meters`.
    */
    private ?array $meters = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var TerrainsGetResponse_items_occupation|null $occupation Only in the response when the request has `include=occupation`.
    */
    private ?TerrainsGetResponse_items_occupation $occupation = null;
    
    /**
     * @var array<OccupationWithCustomer>|null $occupations Only in the response when the request has `include=occupations`.
    */
    private ?array $occupations = null;
    
    /**
     * @var array<Reservation>|null $reservations Only in the response when the request has `include=reservations`.
    */
    private ?array $reservations = null;
    
    /**
     * @var float|null $surfaceArea The surfaceArea property
    */
    private ?float $surfaceArea = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var TerrainsGetResponse_items_terrainType|null $terrainType Only in the response when the request has `include=terrainType`.
    */
    private ?TerrainsGetResponse_items_terrainType $terrainType = null;
    
    /**
     * @var string|null $terrainTypeId The terrainTypeId property
    */
    private ?string $terrainTypeId = null;
    
    /**
     * @var array<Thermostat>|null $thermostats Only in the response when the request has `include=thermostats`.
    */
    private ?array $thermostats = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new TerrainsGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TerrainsGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TerrainsGetResponse_items {
        return new TerrainsGetResponse_items();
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
     * Gets the bookable property value. The bookable property
     * @return bool|null
    */
    public function getBookable(): ?bool {
        return $this->bookable;
    }

    /**
     * Gets the comments property value. Only in the response when the request has `include=comments`.
     * @return array<Comment>|null
    */
    public function getComments(): ?array {
        return $this->comments;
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
     * @return TerrainsGetResponse_items_customer|null
    */
    public function getCustomer(): ?TerrainsGetResponse_items_customer {
        return $this->customer;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'bookable' => fn(ParseNode $n) => $o->setBookable($n->getBooleanValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([TerrainsGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'geoJson' => fn(ParseNode $n) => $o->setGeoJson($n->getObjectValue([TerrainsGetResponse_items_geoJson::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'meterCabinets' => fn(ParseNode $n) => $o->setMeterCabinets($n->getCollectionOfObjectValues([TerrainsGetResponse_items_meterCabinets::class, 'createFromDiscriminatorValue'])),
            'meters' => fn(ParseNode $n) => $o->setMeters($n->getCollectionOfObjectValues([MeterWithLastReading::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'occupation' => fn(ParseNode $n) => $o->setOccupation($n->getObjectValue([TerrainsGetResponse_items_occupation::class, 'createFromDiscriminatorValue'])),
            'occupations' => fn(ParseNode $n) => $o->setOccupations($n->getCollectionOfObjectValues([OccupationWithCustomer::class, 'createFromDiscriminatorValue'])),
            'reservations' => fn(ParseNode $n) => $o->setReservations($n->getCollectionOfObjectValues([Reservation::class, 'createFromDiscriminatorValue'])),
            'surfaceArea' => fn(ParseNode $n) => $o->setSurfaceArea($n->getFloatValue()),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'terrainType' => fn(ParseNode $n) => $o->setTerrainType($n->getObjectValue([TerrainsGetResponse_items_terrainType::class, 'createFromDiscriminatorValue'])),
            'terrainTypeId' => fn(ParseNode $n) => $o->setTerrainTypeId($n->getStringValue()),
            'thermostats' => fn(ParseNode $n) => $o->setThermostats($n->getCollectionOfObjectValues([Thermostat::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the geoJson property value. The geoJson property
     * @return TerrainsGetResponse_items_geoJson|null
    */
    public function getGeoJson(): ?TerrainsGetResponse_items_geoJson {
        return $this->geoJson;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the meterCabinets property value. Only in the response when the request has `include=meterCabinets`.
     * @return array<TerrainsGetResponse_items_meterCabinets>|null
    */
    public function getMeterCabinets(): ?array {
        return $this->meterCabinets;
    }

    /**
     * Gets the meters property value. Only in the response when the request has `include=meters`.
     * @return array<MeterWithLastReading>|null
    */
    public function getMeters(): ?array {
        return $this->meters;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the occupation property value. Only in the response when the request has `include=occupation`.
     * @return TerrainsGetResponse_items_occupation|null
    */
    public function getOccupation(): ?TerrainsGetResponse_items_occupation {
        return $this->occupation;
    }

    /**
     * Gets the occupations property value. Only in the response when the request has `include=occupations`.
     * @return array<OccupationWithCustomer>|null
    */
    public function getOccupations(): ?array {
        return $this->occupations;
    }

    /**
     * Gets the reservations property value. Only in the response when the request has `include=reservations`.
     * @return array<Reservation>|null
    */
    public function getReservations(): ?array {
        return $this->reservations;
    }

    /**
     * Gets the surfaceArea property value. The surfaceArea property
     * @return float|null
    */
    public function getSurfaceArea(): ?float {
        return $this->surfaceArea;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the terrainType property value. Only in the response when the request has `include=terrainType`.
     * @return TerrainsGetResponse_items_terrainType|null
    */
    public function getTerrainType(): ?TerrainsGetResponse_items_terrainType {
        return $this->terrainType;
    }

    /**
     * Gets the terrainTypeId property value. The terrainTypeId property
     * @return string|null
    */
    public function getTerrainTypeId(): ?string {
        return $this->terrainTypeId;
    }

    /**
     * Gets the thermostats property value. Only in the response when the request has `include=thermostats`.
     * @return array<Thermostat>|null
    */
    public function getThermostats(): ?array {
        return $this->thermostats;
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
        $writer->writeBooleanValue('bookable', $this->getBookable());
        $writer->writeCollectionOfObjectValues('comments', $this->getComments());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeObjectValue('geoJson', $this->getGeoJson());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('meterCabinets', $this->getMeterCabinets());
        $writer->writeCollectionOfObjectValues('meters', $this->getMeters());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('occupation', $this->getOccupation());
        $writer->writeCollectionOfObjectValues('occupations', $this->getOccupations());
        $writer->writeCollectionOfObjectValues('reservations', $this->getReservations());
        $writer->writeFloatValue('surfaceArea', $this->getSurfaceArea());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeObjectValue('terrainType', $this->getTerrainType());
        $writer->writeStringValue('terrainTypeId', $this->getTerrainTypeId());
        $writer->writeCollectionOfObjectValues('thermostats', $this->getThermostats());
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
     * Sets the bookable property value. The bookable property
     * @param bool|null $value Value to set for the bookable property.
    */
    public function setBookable(?bool $value): void {
        $this->bookable = $value;
    }

    /**
     * Sets the comments property value. Only in the response when the request has `include=comments`.
     * @param array<Comment>|null $value Value to set for the comments property.
    */
    public function setComments(?array $value): void {
        $this->comments = $value;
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
     * @param TerrainsGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?TerrainsGetResponse_items_customer $value): void {
        $this->customer = $value;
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
     * Sets the geoJson property value. The geoJson property
     * @param TerrainsGetResponse_items_geoJson|null $value Value to set for the geoJson property.
    */
    public function setGeoJson(?TerrainsGetResponse_items_geoJson $value): void {
        $this->geoJson = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the meterCabinets property value. Only in the response when the request has `include=meterCabinets`.
     * @param array<TerrainsGetResponse_items_meterCabinets>|null $value Value to set for the meterCabinets property.
    */
    public function setMeterCabinets(?array $value): void {
        $this->meterCabinets = $value;
    }

    /**
     * Sets the meters property value. Only in the response when the request has `include=meters`.
     * @param array<MeterWithLastReading>|null $value Value to set for the meters property.
    */
    public function setMeters(?array $value): void {
        $this->meters = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the occupation property value. Only in the response when the request has `include=occupation`.
     * @param TerrainsGetResponse_items_occupation|null $value Value to set for the occupation property.
    */
    public function setOccupation(?TerrainsGetResponse_items_occupation $value): void {
        $this->occupation = $value;
    }

    /**
     * Sets the occupations property value. Only in the response when the request has `include=occupations`.
     * @param array<OccupationWithCustomer>|null $value Value to set for the occupations property.
    */
    public function setOccupations(?array $value): void {
        $this->occupations = $value;
    }

    /**
     * Sets the reservations property value. Only in the response when the request has `include=reservations`.
     * @param array<Reservation>|null $value Value to set for the reservations property.
    */
    public function setReservations(?array $value): void {
        $this->reservations = $value;
    }

    /**
     * Sets the surfaceArea property value. The surfaceArea property
     * @param float|null $value Value to set for the surfaceArea property.
    */
    public function setSurfaceArea(?float $value): void {
        $this->surfaceArea = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the terrainType property value. Only in the response when the request has `include=terrainType`.
     * @param TerrainsGetResponse_items_terrainType|null $value Value to set for the terrainType property.
    */
    public function setTerrainType(?TerrainsGetResponse_items_terrainType $value): void {
        $this->terrainType = $value;
    }

    /**
     * Sets the terrainTypeId property value. The terrainTypeId property
     * @param string|null $value Value to set for the terrainTypeId property.
    */
    public function setTerrainTypeId(?string $value): void {
        $this->terrainTypeId = $value;
    }

    /**
     * Sets the thermostats property value. Only in the response when the request has `include=thermostats`.
     * @param array<Thermostat>|null $value Value to set for the thermostats property.
    */
    public function setThermostats(?array $value): void {
        $this->thermostats = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
