<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessMethodWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<AccessLogEntry>|null $accessLogEntries Only in the response when the request has `include=accessLogEntries`.
    */
    private ?array $accessLogEntries = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<AuditLog>|null $auditLogs Only in the response when the request has `include=auditLogs`.
    */
    private ?array $auditLogs = null;
    
    /**
     * @var bool|null $autoConvertToLpr The autoConvertToLpr property
    */
    private ?bool $autoConvertToLpr = null;
    
    /**
     * @var string|null $brand The brand property
    */
    private ?string $brand = null;
    
    /**
     * @var string|null $cardLabel Only in the response when the request has `include=cardLabel`.
    */
    private ?string $cardLabel = null;
    
    /**
     * @var string|null $color The color property
    */
    private ?string $color = null;
    
    /**
     * @var string|null $comments The comments property
    */
    private ?string $comments = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var AccessMethodWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?AccessMethodWithRelations_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var bool|null $doNotAutoExtend The doNotAutoExtend property
    */
    private ?bool $doNotAutoExtend = null;
    
    /**
     * @var array<EventLog>|null $eventLogs Only in the response when the request has `include=eventLogs`.
    */
    private ?array $eventLogs = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastAccessLogAt The lastAccessLogAt property
    */
    private ?DateTime $lastAccessLogAt = null;
    
    /**
     * @var AccessMethodWithRelations_lastAccessLogEntry|null $lastAccessLogEntry Only in the response when the request has `include=lastAccessLogEntry`.
    */
    private ?AccessMethodWithRelations_lastAccessLogEntry $lastAccessLogEntry = null;
    
    /**
     * @var string|null $lastAccessLogEntryId The lastAccessLogEntryId property
    */
    private ?string $lastAccessLogEntryId = null;
    
    /**
     * @var DateTime|null $lastSyncedAt The lastSyncedAt property
    */
    private ?DateTime $lastSyncedAt = null;
    
    /**
     * @var string|null $model The model property
    */
    private ?string $model = null;
    
    /**
     * @var array<AccessMethodOperation>|null $operations Only in the response when the request has `include=operations`.
    */
    private ?array $operations = null;
    
    /**
     * @var DateTime|null $periodFrom The periodFrom property
    */
    private ?DateTime $periodFrom = null;
    
    /**
     * @var DateTime|null $periodTo The periodTo property
    */
    private ?DateTime $periodTo = null;
    
    /**
     * @var array<PrintQueueJob>|null $printQueueJobs Only in the response when the request has `include=printQueueJobs`.
    */
    private ?array $printQueueJobs = null;
    
    /**
     * @var AccessMethodWithRelations_reservation|null $reservation Only in the response when the request has `include=reservation`.
    */
    private ?AccessMethodWithRelations_reservation $reservation = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var AccessMethodWithRelations_status|null $status The status property
    */
    private ?AccessMethodWithRelations_status $status = null;
    
    /**
     * @var AccessMethodWithRelations_type|null $type The type property
    */
    private ?AccessMethodWithRelations_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * @var array<VehiclePresence>|null $vehiclePresences Only in the response when the request has `include=vehiclePresences`.
    */
    private ?array $vehiclePresences = null;
    
    /**
     * @var array<WalletPass>|null $walletPasses Only in the response when the request has `include=walletPasses`.
    */
    private ?array $walletPasses = null;
    
    /**
     * Instantiates a new AccessMethodWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodWithRelations {
        return new AccessMethodWithRelations();
    }

    /**
     * Gets the accessLogEntries property value. Only in the response when the request has `include=accessLogEntries`.
     * @return array<AccessLogEntry>|null
    */
    public function getAccessLogEntries(): ?array {
        return $this->accessLogEntries;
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
     * Gets the autoConvertToLpr property value. The autoConvertToLpr property
     * @return bool|null
    */
    public function getAutoConvertToLpr(): ?bool {
        return $this->autoConvertToLpr;
    }

    /**
     * Gets the brand property value. The brand property
     * @return string|null
    */
    public function getBrand(): ?string {
        return $this->brand;
    }

    /**
     * Gets the cardLabel property value. Only in the response when the request has `include=cardLabel`.
     * @return string|null
    */
    public function getCardLabel(): ?string {
        return $this->cardLabel;
    }

    /**
     * Gets the color property value. The color property
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the comments property value. The comments property
     * @return string|null
    */
    public function getComments(): ?string {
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
     * @return AccessMethodWithRelations_customer|null
    */
    public function getCustomer(): ?AccessMethodWithRelations_customer {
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
     * Gets the doNotAutoExtend property value. The doNotAutoExtend property
     * @return bool|null
    */
    public function getDoNotAutoExtend(): ?bool {
        return $this->doNotAutoExtend;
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
            'accessLogEntries' => fn(ParseNode $n) => $o->setAccessLogEntries($n->getCollectionOfObjectValues([AccessLogEntry::class, 'createFromDiscriminatorValue'])),
            'auditLogs' => fn(ParseNode $n) => $o->setAuditLogs($n->getCollectionOfObjectValues([AuditLog::class, 'createFromDiscriminatorValue'])),
            'autoConvertToLpr' => fn(ParseNode $n) => $o->setAutoConvertToLpr($n->getBooleanValue()),
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getStringValue()),
            'cardLabel' => fn(ParseNode $n) => $o->setCardLabel($n->getStringValue()),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([AccessMethodWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'doNotAutoExtend' => fn(ParseNode $n) => $o->setDoNotAutoExtend($n->getBooleanValue()),
            'eventLogs' => fn(ParseNode $n) => $o->setEventLogs($n->getCollectionOfObjectValues([EventLog::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastAccessLogAt' => fn(ParseNode $n) => $o->setLastAccessLogAt($n->getDateTimeValue()),
            'lastAccessLogEntry' => fn(ParseNode $n) => $o->setLastAccessLogEntry($n->getObjectValue([AccessMethodWithRelations_lastAccessLogEntry::class, 'createFromDiscriminatorValue'])),
            'lastAccessLogEntryId' => fn(ParseNode $n) => $o->setLastAccessLogEntryId($n->getStringValue()),
            'lastSyncedAt' => fn(ParseNode $n) => $o->setLastSyncedAt($n->getDateTimeValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'operations' => fn(ParseNode $n) => $o->setOperations($n->getCollectionOfObjectValues([AccessMethodOperation::class, 'createFromDiscriminatorValue'])),
            'periodFrom' => fn(ParseNode $n) => $o->setPeriodFrom($n->getDateTimeValue()),
            'periodTo' => fn(ParseNode $n) => $o->setPeriodTo($n->getDateTimeValue()),
            'printQueueJobs' => fn(ParseNode $n) => $o->setPrintQueueJobs($n->getCollectionOfObjectValues([PrintQueueJob::class, 'createFromDiscriminatorValue'])),
            'reservation' => fn(ParseNode $n) => $o->setReservation($n->getObjectValue([AccessMethodWithRelations_reservation::class, 'createFromDiscriminatorValue'])),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessMethodWithRelations_status::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(AccessMethodWithRelations_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
            'vehiclePresences' => fn(ParseNode $n) => $o->setVehiclePresences($n->getCollectionOfObjectValues([VehiclePresence::class, 'createFromDiscriminatorValue'])),
            'walletPasses' => fn(ParseNode $n) => $o->setWalletPasses($n->getCollectionOfObjectValues([WalletPass::class, 'createFromDiscriminatorValue'])),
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
     * Gets the lastAccessLogAt property value. The lastAccessLogAt property
     * @return DateTime|null
    */
    public function getLastAccessLogAt(): ?DateTime {
        return $this->lastAccessLogAt;
    }

    /**
     * Gets the lastAccessLogEntry property value. Only in the response when the request has `include=lastAccessLogEntry`.
     * @return AccessMethodWithRelations_lastAccessLogEntry|null
    */
    public function getLastAccessLogEntry(): ?AccessMethodWithRelations_lastAccessLogEntry {
        return $this->lastAccessLogEntry;
    }

    /**
     * Gets the lastAccessLogEntryId property value. The lastAccessLogEntryId property
     * @return string|null
    */
    public function getLastAccessLogEntryId(): ?string {
        return $this->lastAccessLogEntryId;
    }

    /**
     * Gets the lastSyncedAt property value. The lastSyncedAt property
     * @return DateTime|null
    */
    public function getLastSyncedAt(): ?DateTime {
        return $this->lastSyncedAt;
    }

    /**
     * Gets the model property value. The model property
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the operations property value. Only in the response when the request has `include=operations`.
     * @return array<AccessMethodOperation>|null
    */
    public function getOperations(): ?array {
        return $this->operations;
    }

    /**
     * Gets the periodFrom property value. The periodFrom property
     * @return DateTime|null
    */
    public function getPeriodFrom(): ?DateTime {
        return $this->periodFrom;
    }

    /**
     * Gets the periodTo property value. The periodTo property
     * @return DateTime|null
    */
    public function getPeriodTo(): ?DateTime {
        return $this->periodTo;
    }

    /**
     * Gets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @return array<PrintQueueJob>|null
    */
    public function getPrintQueueJobs(): ?array {
        return $this->printQueueJobs;
    }

    /**
     * Gets the reservation property value. Only in the response when the request has `include=reservation`.
     * @return AccessMethodWithRelations_reservation|null
    */
    public function getReservation(): ?AccessMethodWithRelations_reservation {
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
     * Gets the status property value. The status property
     * @return AccessMethodWithRelations_status|null
    */
    public function getStatus(): ?AccessMethodWithRelations_status {
        return $this->status;
    }

    /**
     * Gets the type property value. The type property
     * @return AccessMethodWithRelations_type|null
    */
    public function getType(): ?AccessMethodWithRelations_type {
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
     * Gets the value property value. The value property
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Gets the vehiclePresences property value. Only in the response when the request has `include=vehiclePresences`.
     * @return array<VehiclePresence>|null
    */
    public function getVehiclePresences(): ?array {
        return $this->vehiclePresences;
    }

    /**
     * Gets the walletPasses property value. Only in the response when the request has `include=walletPasses`.
     * @return array<WalletPass>|null
    */
    public function getWalletPasses(): ?array {
        return $this->walletPasses;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('accessLogEntries', $this->getAccessLogEntries());
        $writer->writeCollectionOfObjectValues('auditLogs', $this->getAuditLogs());
        $writer->writeBooleanValue('autoConvertToLpr', $this->getAutoConvertToLpr());
        $writer->writeStringValue('brand', $this->getBrand());
        $writer->writeStringValue('cardLabel', $this->getCardLabel());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('comments', $this->getComments());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeBooleanValue('doNotAutoExtend', $this->getDoNotAutoExtend());
        $writer->writeCollectionOfObjectValues('eventLogs', $this->getEventLogs());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastAccessLogAt', $this->getLastAccessLogAt());
        $writer->writeObjectValue('lastAccessLogEntry', $this->getLastAccessLogEntry());
        $writer->writeStringValue('lastAccessLogEntryId', $this->getLastAccessLogEntryId());
        $writer->writeDateTimeValue('lastSyncedAt', $this->getLastSyncedAt());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeCollectionOfObjectValues('operations', $this->getOperations());
        $writer->writeDateTimeValue('periodFrom', $this->getPeriodFrom());
        $writer->writeDateTimeValue('periodTo', $this->getPeriodTo());
        $writer->writeCollectionOfObjectValues('printQueueJobs', $this->getPrintQueueJobs());
        $writer->writeObjectValue('reservation', $this->getReservation());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('value', $this->getValue());
        $writer->writeCollectionOfObjectValues('vehiclePresences', $this->getVehiclePresences());
        $writer->writeCollectionOfObjectValues('walletPasses', $this->getWalletPasses());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessLogEntries property value. Only in the response when the request has `include=accessLogEntries`.
     * @param array<AccessLogEntry>|null $value Value to set for the accessLogEntries property.
    */
    public function setAccessLogEntries(?array $value): void {
        $this->accessLogEntries = $value;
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
     * Sets the autoConvertToLpr property value. The autoConvertToLpr property
     * @param bool|null $value Value to set for the autoConvertToLpr property.
    */
    public function setAutoConvertToLpr(?bool $value): void {
        $this->autoConvertToLpr = $value;
    }

    /**
     * Sets the brand property value. The brand property
     * @param string|null $value Value to set for the brand property.
    */
    public function setBrand(?string $value): void {
        $this->brand = $value;
    }

    /**
     * Sets the cardLabel property value. Only in the response when the request has `include=cardLabel`.
     * @param string|null $value Value to set for the cardLabel property.
    */
    public function setCardLabel(?string $value): void {
        $this->cardLabel = $value;
    }

    /**
     * Sets the color property value. The color property
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the comments property value. The comments property
     * @param string|null $value Value to set for the comments property.
    */
    public function setComments(?string $value): void {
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
     * @param AccessMethodWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?AccessMethodWithRelations_customer $value): void {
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
     * Sets the doNotAutoExtend property value. The doNotAutoExtend property
     * @param bool|null $value Value to set for the doNotAutoExtend property.
    */
    public function setDoNotAutoExtend(?bool $value): void {
        $this->doNotAutoExtend = $value;
    }

    /**
     * Sets the eventLogs property value. Only in the response when the request has `include=eventLogs`.
     * @param array<EventLog>|null $value Value to set for the eventLogs property.
    */
    public function setEventLogs(?array $value): void {
        $this->eventLogs = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastAccessLogAt property value. The lastAccessLogAt property
     * @param DateTime|null $value Value to set for the lastAccessLogAt property.
    */
    public function setLastAccessLogAt(?DateTime $value): void {
        $this->lastAccessLogAt = $value;
    }

    /**
     * Sets the lastAccessLogEntry property value. Only in the response when the request has `include=lastAccessLogEntry`.
     * @param AccessMethodWithRelations_lastAccessLogEntry|null $value Value to set for the lastAccessLogEntry property.
    */
    public function setLastAccessLogEntry(?AccessMethodWithRelations_lastAccessLogEntry $value): void {
        $this->lastAccessLogEntry = $value;
    }

    /**
     * Sets the lastAccessLogEntryId property value. The lastAccessLogEntryId property
     * @param string|null $value Value to set for the lastAccessLogEntryId property.
    */
    public function setLastAccessLogEntryId(?string $value): void {
        $this->lastAccessLogEntryId = $value;
    }

    /**
     * Sets the lastSyncedAt property value. The lastSyncedAt property
     * @param DateTime|null $value Value to set for the lastSyncedAt property.
    */
    public function setLastSyncedAt(?DateTime $value): void {
        $this->lastSyncedAt = $value;
    }

    /**
     * Sets the model property value. The model property
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the operations property value. Only in the response when the request has `include=operations`.
     * @param array<AccessMethodOperation>|null $value Value to set for the operations property.
    */
    public function setOperations(?array $value): void {
        $this->operations = $value;
    }

    /**
     * Sets the periodFrom property value. The periodFrom property
     * @param DateTime|null $value Value to set for the periodFrom property.
    */
    public function setPeriodFrom(?DateTime $value): void {
        $this->periodFrom = $value;
    }

    /**
     * Sets the periodTo property value. The periodTo property
     * @param DateTime|null $value Value to set for the periodTo property.
    */
    public function setPeriodTo(?DateTime $value): void {
        $this->periodTo = $value;
    }

    /**
     * Sets the printQueueJobs property value. Only in the response when the request has `include=printQueueJobs`.
     * @param array<PrintQueueJob>|null $value Value to set for the printQueueJobs property.
    */
    public function setPrintQueueJobs(?array $value): void {
        $this->printQueueJobs = $value;
    }

    /**
     * Sets the reservation property value. Only in the response when the request has `include=reservation`.
     * @param AccessMethodWithRelations_reservation|null $value Value to set for the reservation property.
    */
    public function setReservation(?AccessMethodWithRelations_reservation $value): void {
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
     * Sets the status property value. The status property
     * @param AccessMethodWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?AccessMethodWithRelations_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param AccessMethodWithRelations_type|null $value Value to set for the type property.
    */
    public function setType(?AccessMethodWithRelations_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

    /**
     * Sets the vehiclePresences property value. Only in the response when the request has `include=vehiclePresences`.
     * @param array<VehiclePresence>|null $value Value to set for the vehiclePresences property.
    */
    public function setVehiclePresences(?array $value): void {
        $this->vehiclePresences = $value;
    }

    /**
     * Sets the walletPasses property value. Only in the response when the request has `include=walletPasses`.
     * @param array<WalletPass>|null $value Value to set for the walletPasses property.
    */
    public function setWalletPasses(?array $value): void {
        $this->walletPasses = $value;
    }

    /**
     * Gets the customFields property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getCustomFields(): mixed {
        return $this->additionalData['customFields'] ?? null;
    }

    /**
     * Sets the customFields property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the customFields property.
    */
    public function setCustomFields(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['customFields'] = $value;
    }

    /**
     * Gets the metadata property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getMetadata(): mixed {
        return $this->additionalData['metadata'] ?? null;
    }

    /**
     * Sets the metadata property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the metadata property.
    */
    public function setMetadata(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['metadata'] = $value;
    }

}
