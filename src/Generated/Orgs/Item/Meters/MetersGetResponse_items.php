<?php

namespace Tillor\Generated\Orgs\Item\Meters;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Tillor\Generated\Models\AuditLog;
use Tillor\Generated\Models\Comment;
use Tillor\Generated\Models\EventLog;
use Tillor\Generated\Models\IntegrationAlarm;
use Tillor\Generated\Models\MeterAnomaly;
use Tillor\Generated\Models\MeterConsumptionBatch;
use Tillor\Generated\Models\MeterReading;
use Tillor\Generated\Models\Task;

class MetersGetResponse_items implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<IntegrationAlarm>|null $alarms Only in the response when the request has `include=alarms`.
    */
    private ?array $alarms = null;
    
    /**
     * @var array<MeterAnomaly>|null $anomalies Only in the response when the request has `include=anomalies`.
    */
    private ?array $anomalies = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var array<Comment>|null $comments Only in the response when the request has `include=comments`.
    */
    private ?array $comments = null;
    
    /**
     * @var array<MeterConsumptionBatch>|null $consumptionBatches Only in the response when the request has `include=consumptionBatches`.
    */
    private ?array $consumptionBatches = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var MetersGetResponse_items_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?MetersGetResponse_items_customer $customer = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var MetersGetResponse_items_icyMetadata|null $icyMetadata Only in the response when the request has `include=icyMetadata`.
    */
    private ?MetersGetResponse_items_icyMetadata $icyMetadata = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var MetersGetResponse_items_lastReading|null $lastReading Only in the response when the request has `include=lastReading`.
    */
    private ?MetersGetResponse_items_lastReading $lastReading = null;
    
    /**
     * @var string|null $lastReadingId The lastReadingId property
    */
    private ?string $lastReadingId = null;
    
    /**
     * @var MetersGetResponse_items_meterCabinet|null $meterCabinet Only in the response when the request has `include=meterCabinet`.
    */
    private ?MetersGetResponse_items_meterCabinet $meterCabinet = null;
    
    /**
     * @var string|null $meterCabinetId The meterCabinetId property
    */
    private ?string $meterCabinetId = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var MetersGetResponse_items_occupation|null $occupation Only in the response when the request has `include=occupation`.
    */
    private ?MetersGetResponse_items_occupation $occupation = null;
    
    /**
     * @var MetersGetResponse_items_provider|null $provider The provider property
    */
    private ?MetersGetResponse_items_provider $provider = null;
    
    /**
     * @var array<MeterReading>|null $readings Only in the response when the request has `include=readings`.
    */
    private ?array $readings = null;
    
    /**
     * @var string|null $serial The serial property
    */
    private ?string $serial = null;
    
    /**
     * @var array<Task>|null $tasks Only in the response when the request has `include=tasks`.
    */
    private ?array $tasks = null;
    
    /**
     * @var MetersGetResponse_items_terrain|null $terrain Only in the response when the request has `include=terrain`.
    */
    private ?MetersGetResponse_items_terrain $terrain = null;
    
    /**
     * @var string|null $terrainId The terrainId property
    */
    private ?string $terrainId = null;
    
    /**
     * @var MetersGetResponse_items_tillorEm300Metadata|null $tillorEm300Metadata Only in the response when the request has `include=tillorEm300Metadata`.
    */
    private ?MetersGetResponse_items_tillorEm300Metadata $tillorEm300Metadata = null;
    
    /**
     * @var MetersGetResponse_items_tillorHydrodigitMetadata|null $tillorHydrodigitMetadata Only in the response when the request has `include=tillorHydrodigitMetadata`.
    */
    private ?MetersGetResponse_items_tillorHydrodigitMetadata $tillorHydrodigitMetadata = null;
    
    /**
     * @var MetersGetResponse_items_type|null $type The type property
    */
    private ?MetersGetResponse_items_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new MetersGetResponse_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MetersGetResponse_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MetersGetResponse_items {
        return new MetersGetResponse_items();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the alarms property value. Only in the response when the request has `include=alarms`.
     * @return array<IntegrationAlarm>|null
    */
    public function getAlarms(): ?array {
        return $this->alarms;
    }

    /**
     * Gets the anomalies property value. Only in the response when the request has `include=anomalies`.
     * @return array<MeterAnomaly>|null
    */
    public function getAnomalies(): ?array {
        return $this->anomalies;
    }

    /**
     * Gets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @return array<AuditLog>|null
    */
    public function getAuditLogs(): ?array {
        return $this->auditLogs;
    }

    /**
     * Gets the comments property value. Only in the response when the request has `include=comments`.
     * @return array<Comment>|null
    */
    public function getComments(): ?array {
        return $this->comments;
    }

    /**
     * Gets the consumptionBatches property value. Only in the response when the request has `include=consumptionBatches`.
     * @return array<MeterConsumptionBatch>|null
    */
    public function getConsumptionBatches(): ?array {
        return $this->consumptionBatches;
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
     * @return MetersGetResponse_items_customer|null
    */
    public function getCustomer(): ?MetersGetResponse_items_customer {
        return $this->customer;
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
            'alarms' => fn(ParseNode $n) => $o->setAlarms($n->getCollectionOfObjectValues([IntegrationAlarm::class, 'createFromDiscriminatorValue'])),
            'anomalies' => fn(ParseNode $n) => $o->setAnomalies($n->getCollectionOfObjectValues([MeterAnomaly::class, 'createFromDiscriminatorValue'])),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getCollectionOfObjectValues([Comment::class, 'createFromDiscriminatorValue'])),
            'consumptionBatches' => fn(ParseNode $n) => $o->setConsumptionBatches($n->getCollectionOfObjectValues([MeterConsumptionBatch::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([MetersGetResponse_items_customer::class, 'createFromDiscriminatorValue'])),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'icyMetadata' => fn(ParseNode $n) => $o->setIcyMetadata($n->getObjectValue([MetersGetResponse_items_icyMetadata::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastReading' => fn(ParseNode $n) => $o->setLastReading($n->getObjectValue([MetersGetResponse_items_lastReading::class, 'createFromDiscriminatorValue'])),
            'lastReadingId' => fn(ParseNode $n) => $o->setLastReadingId($n->getStringValue()),
            'meterCabinet' => fn(ParseNode $n) => $o->setMeterCabinet($n->getObjectValue([MetersGetResponse_items_meterCabinet::class, 'createFromDiscriminatorValue'])),
            'meterCabinetId' => fn(ParseNode $n) => $o->setMeterCabinetId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'occupation' => fn(ParseNode $n) => $o->setOccupation($n->getObjectValue([MetersGetResponse_items_occupation::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getEnumValue(MetersGetResponse_items_provider::class)),
            'readings' => fn(ParseNode $n) => $o->setReadings($n->getCollectionOfObjectValues([MeterReading::class, 'createFromDiscriminatorValue'])),
            'serial' => fn(ParseNode $n) => $o->setSerial($n->getStringValue()),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getCollectionOfObjectValues([Task::class, 'createFromDiscriminatorValue'])),
            'terrain' => fn(ParseNode $n) => $o->setTerrain($n->getObjectValue([MetersGetResponse_items_terrain::class, 'createFromDiscriminatorValue'])),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getStringValue()),
            'tillorEm300Metadata' => fn(ParseNode $n) => $o->setTillorEm300Metadata($n->getObjectValue([MetersGetResponse_items_tillorEm300Metadata::class, 'createFromDiscriminatorValue'])),
            'tillorHydrodigitMetadata' => fn(ParseNode $n) => $o->setTillorHydrodigitMetadata($n->getObjectValue([MetersGetResponse_items_tillorHydrodigitMetadata::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(MetersGetResponse_items_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the icyMetadata property value. Only in the response when the request has `include=icyMetadata`.
     * @return MetersGetResponse_items_icyMetadata|null
    */
    public function getIcyMetadata(): ?MetersGetResponse_items_icyMetadata {
        return $this->icyMetadata;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastReading property value. Only in the response when the request has `include=lastReading`.
     * @return MetersGetResponse_items_lastReading|null
    */
    public function getLastReading(): ?MetersGetResponse_items_lastReading {
        return $this->lastReading;
    }

    /**
     * Gets the lastReadingId property value. The lastReadingId property
     * @return string|null
    */
    public function getLastReadingId(): ?string {
        return $this->lastReadingId;
    }

    /**
     * Gets the meterCabinet property value. Only in the response when the request has `include=meterCabinet`.
     * @return MetersGetResponse_items_meterCabinet|null
    */
    public function getMeterCabinet(): ?MetersGetResponse_items_meterCabinet {
        return $this->meterCabinet;
    }

    /**
     * Gets the meterCabinetId property value. The meterCabinetId property
     * @return string|null
    */
    public function getMeterCabinetId(): ?string {
        return $this->meterCabinetId;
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
     * @return MetersGetResponse_items_occupation|null
    */
    public function getOccupation(): ?MetersGetResponse_items_occupation {
        return $this->occupation;
    }

    /**
     * Gets the provider property value. The provider property
     * @return MetersGetResponse_items_provider|null
    */
    public function getProvider(): ?MetersGetResponse_items_provider {
        return $this->provider;
    }

    /**
     * Gets the readings property value. Only in the response when the request has `include=readings`.
     * @return array<MeterReading>|null
    */
    public function getReadings(): ?array {
        return $this->readings;
    }

    /**
     * Gets the serial property value. The serial property
     * @return string|null
    */
    public function getSerial(): ?string {
        return $this->serial;
    }

    /**
     * Gets the tasks property value. Only in the response when the request has `include=tasks`.
     * @return array<Task>|null
    */
    public function getTasks(): ?array {
        return $this->tasks;
    }

    /**
     * Gets the terrain property value. Only in the response when the request has `include=terrain`.
     * @return MetersGetResponse_items_terrain|null
    */
    public function getTerrain(): ?MetersGetResponse_items_terrain {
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
     * Gets the tillorEm300Metadata property value. Only in the response when the request has `include=tillorEm300Metadata`.
     * @return MetersGetResponse_items_tillorEm300Metadata|null
    */
    public function getTillorEm300Metadata(): ?MetersGetResponse_items_tillorEm300Metadata {
        return $this->tillorEm300Metadata;
    }

    /**
     * Gets the tillorHydrodigitMetadata property value. Only in the response when the request has `include=tillorHydrodigitMetadata`.
     * @return MetersGetResponse_items_tillorHydrodigitMetadata|null
    */
    public function getTillorHydrodigitMetadata(): ?MetersGetResponse_items_tillorHydrodigitMetadata {
        return $this->tillorHydrodigitMetadata;
    }

    /**
     * Gets the type property value. The type property
     * @return MetersGetResponse_items_type|null
    */
    public function getType(): ?MetersGetResponse_items_type {
        return $this->type;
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
        $writer->writeCollectionOfObjectValues('alarms', $this->getAlarms());
        $writer->writeCollectionOfObjectValues('anomalies', $this->getAnomalies());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeCollectionOfObjectValues('comments', $this->getComments());
        $writer->writeCollectionOfObjectValues('consumptionBatches', $this->getConsumptionBatches());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeObjectValue('icyMetadata', $this->getIcyMetadata());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('lastReading', $this->getLastReading());
        $writer->writeStringValue('lastReadingId', $this->getLastReadingId());
        $writer->writeObjectValue('meterCabinet', $this->getMeterCabinet());
        $writer->writeStringValue('meterCabinetId', $this->getMeterCabinetId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('occupation', $this->getOccupation());
        $writer->writeEnumValue('provider', $this->getProvider());
        $writer->writeCollectionOfObjectValues('readings', $this->getReadings());
        $writer->writeStringValue('serial', $this->getSerial());
        $writer->writeCollectionOfObjectValues('tasks', $this->getTasks());
        $writer->writeObjectValue('terrain', $this->getTerrain());
        $writer->writeStringValue('terrainId', $this->getTerrainId());
        $writer->writeObjectValue('tillorEm300Metadata', $this->getTillorEm300Metadata());
        $writer->writeObjectValue('tillorHydrodigitMetadata', $this->getTillorHydrodigitMetadata());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the alarms property value. Only in the response when the request has `include=alarms`.
     * @param array<IntegrationAlarm>|null $value Value to set for the alarms property.
    */
    public function setAlarms(?array $value): void {
        $this->alarms = $value;
    }

    /**
     * Sets the anomalies property value. Only in the response when the request has `include=anomalies`.
     * @param array<MeterAnomaly>|null $value Value to set for the anomalies property.
    */
    public function setAnomalies(?array $value): void {
        $this->anomalies = $value;
    }

    /**
     * Sets the auditLogs property value. Only in the response when the request has `include=auditLogs`.
     * @param array<AuditLog>|null $value Value to set for the auditLogs property.
    */
    public function setAuditLogs(?array $value): void {
        $this->auditLogs = $value;
    }

    /**
     * Sets the comments property value. Only in the response when the request has `include=comments`.
     * @param array<Comment>|null $value Value to set for the comments property.
    */
    public function setComments(?array $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the consumptionBatches property value. Only in the response when the request has `include=consumptionBatches`.
     * @param array<MeterConsumptionBatch>|null $value Value to set for the consumptionBatches property.
    */
    public function setConsumptionBatches(?array $value): void {
        $this->consumptionBatches = $value;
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
     * @param MetersGetResponse_items_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?MetersGetResponse_items_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the icyMetadata property value. Only in the response when the request has `include=icyMetadata`.
     * @param MetersGetResponse_items_icyMetadata|null $value Value to set for the icyMetadata property.
    */
    public function setIcyMetadata(?MetersGetResponse_items_icyMetadata $value): void {
        $this->icyMetadata = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastReading property value. Only in the response when the request has `include=lastReading`.
     * @param MetersGetResponse_items_lastReading|null $value Value to set for the lastReading property.
    */
    public function setLastReading(?MetersGetResponse_items_lastReading $value): void {
        $this->lastReading = $value;
    }

    /**
     * Sets the lastReadingId property value. The lastReadingId property
     * @param string|null $value Value to set for the lastReadingId property.
    */
    public function setLastReadingId(?string $value): void {
        $this->lastReadingId = $value;
    }

    /**
     * Sets the meterCabinet property value. Only in the response when the request has `include=meterCabinet`.
     * @param MetersGetResponse_items_meterCabinet|null $value Value to set for the meterCabinet property.
    */
    public function setMeterCabinet(?MetersGetResponse_items_meterCabinet $value): void {
        $this->meterCabinet = $value;
    }

    /**
     * Sets the meterCabinetId property value. The meterCabinetId property
     * @param string|null $value Value to set for the meterCabinetId property.
    */
    public function setMeterCabinetId(?string $value): void {
        $this->meterCabinetId = $value;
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
     * @param MetersGetResponse_items_occupation|null $value Value to set for the occupation property.
    */
    public function setOccupation(?MetersGetResponse_items_occupation $value): void {
        $this->occupation = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param MetersGetResponse_items_provider|null $value Value to set for the provider property.
    */
    public function setProvider(?MetersGetResponse_items_provider $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the readings property value. Only in the response when the request has `include=readings`.
     * @param array<MeterReading>|null $value Value to set for the readings property.
    */
    public function setReadings(?array $value): void {
        $this->readings = $value;
    }

    /**
     * Sets the serial property value. The serial property
     * @param string|null $value Value to set for the serial property.
    */
    public function setSerial(?string $value): void {
        $this->serial = $value;
    }

    /**
     * Sets the tasks property value. Only in the response when the request has `include=tasks`.
     * @param array<Task>|null $value Value to set for the tasks property.
    */
    public function setTasks(?array $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the terrain property value. Only in the response when the request has `include=terrain`.
     * @param MetersGetResponse_items_terrain|null $value Value to set for the terrain property.
    */
    public function setTerrain(?MetersGetResponse_items_terrain $value): void {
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
     * Sets the tillorEm300Metadata property value. Only in the response when the request has `include=tillorEm300Metadata`.
     * @param MetersGetResponse_items_tillorEm300Metadata|null $value Value to set for the tillorEm300Metadata property.
    */
    public function setTillorEm300Metadata(?MetersGetResponse_items_tillorEm300Metadata $value): void {
        $this->tillorEm300Metadata = $value;
    }

    /**
     * Sets the tillorHydrodigitMetadata property value. Only in the response when the request has `include=tillorHydrodigitMetadata`.
     * @param MetersGetResponse_items_tillorHydrodigitMetadata|null $value Value to set for the tillorHydrodigitMetadata property.
    */
    public function setTillorHydrodigitMetadata(?MetersGetResponse_items_tillorHydrodigitMetadata $value): void {
        $this->tillorHydrodigitMetadata = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param MetersGetResponse_items_type|null $value Value to set for the type property.
    */
    public function setType(?MetersGetResponse_items_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
