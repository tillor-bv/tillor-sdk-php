<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoConvertToLpr The autoConvertToLpr property
    */
    private ?bool $autoConvertToLpr = null;
    
    /**
     * @var string|null $brand The brand property
    */
    private ?string $brand = null;
    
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
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var bool|null $doNotAutoExtend The doNotAutoExtend property
    */
    private ?bool $doNotAutoExtend = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastAccessLogAt The lastAccessLogAt property
    */
    private ?DateTime $lastAccessLogAt = null;
    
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
     * @var DateTime|null $periodFrom The periodFrom property
    */
    private ?DateTime $periodFrom = null;
    
    /**
     * @var DateTime|null $periodTo The periodTo property
    */
    private ?DateTime $periodTo = null;
    
    /**
     * @var string|null $reservationId The reservationId property
    */
    private ?string $reservationId = null;
    
    /**
     * @var PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_status|null $status The status property
    */
    private ?PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_status $status = null;
    
    /**
     * @var PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_type|null $type The type property
    */
    private ?PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod {
        return new PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoConvertToLpr' => fn(ParseNode $n) => $o->setAutoConvertToLpr($n->getBooleanValue()),
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getStringValue()),
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'doNotAutoExtend' => fn(ParseNode $n) => $o->setDoNotAutoExtend($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastAccessLogAt' => fn(ParseNode $n) => $o->setLastAccessLogAt($n->getDateTimeValue()),
            'lastAccessLogEntryId' => fn(ParseNode $n) => $o->setLastAccessLogEntryId($n->getStringValue()),
            'lastSyncedAt' => fn(ParseNode $n) => $o->setLastSyncedAt($n->getDateTimeValue()),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'periodFrom' => fn(ParseNode $n) => $o->setPeriodFrom($n->getDateTimeValue()),
            'periodTo' => fn(ParseNode $n) => $o->setPeriodTo($n->getDateTimeValue()),
            'reservationId' => fn(ParseNode $n) => $o->setReservationId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_status::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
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
     * Gets the reservationId property value. The reservationId property
     * @return string|null
    */
    public function getReservationId(): ?string {
        return $this->reservationId;
    }

    /**
     * Gets the status property value. The status property
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_status|null
    */
    public function getStatus(): ?PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_status {
        return $this->status;
    }

    /**
     * Gets the type property value. The type property
     * @return PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_type|null
    */
    public function getType(): ?PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_type {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoConvertToLpr', $this->getAutoConvertToLpr());
        $writer->writeStringValue('brand', $this->getBrand());
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('comments', $this->getComments());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeBooleanValue('doNotAutoExtend', $this->getDoNotAutoExtend());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastAccessLogAt', $this->getLastAccessLogAt());
        $writer->writeStringValue('lastAccessLogEntryId', $this->getLastAccessLogEntryId());
        $writer->writeDateTimeValue('lastSyncedAt', $this->getLastSyncedAt());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeDateTimeValue('periodFrom', $this->getPeriodFrom());
        $writer->writeDateTimeValue('periodTo', $this->getPeriodTo());
        $writer->writeStringValue('reservationId', $this->getReservationId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the reservationId property value. The reservationId property
     * @param string|null $value Value to set for the reservationId property.
    */
    public function setReservationId(?string $value): void {
        $this->reservationId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_status|null $value Value to set for the status property.
    */
    public function setStatus(?PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_type|null $value Value to set for the type property.
    */
    public function setType(?PrintQueueJobWithRelationsForCancelPrintQueueJob_accessMethod_type $value): void {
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
