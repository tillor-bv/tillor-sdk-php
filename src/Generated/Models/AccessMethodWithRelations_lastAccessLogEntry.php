<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Only in the response when the request has `include=lastAccessLogEntry`.
*/
class AccessMethodWithRelations_lastAccessLogEntry implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var AccessMethodWithRelations_lastAccessLogEntry_accessMethodStatus|null $accessMethodStatus The accessMethodStatus property
    */
    private ?AccessMethodWithRelations_lastAccessLogEntry_accessMethodStatus $accessMethodStatus = null;
    
    /**
     * @var AccessMethodWithRelations_lastAccessLogEntry_accessMethodType|null $accessMethodType The accessMethodType property
    */
    private ?AccessMethodWithRelations_lastAccessLogEntry_accessMethodType $accessMethodType = null;
    
    /**
     * @var string|null $accessPointId The accessPointId property
    */
    private ?string $accessPointId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $externalUuid The externalUuid property
    */
    private ?string $externalUuid = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $matchedLprEntryId The matchedLprEntryId property
    */
    private ?string $matchedLprEntryId = null;
    
    /**
     * @var DateTime|null $secondReadingAt The secondReadingAt property
    */
    private ?DateTime $secondReadingAt = null;
    
    /**
     * @var AccessMethodWithRelations_lastAccessLogEntry_secondReadingOutcome|null $secondReadingOutcome The secondReadingOutcome property
    */
    private ?AccessMethodWithRelations_lastAccessLogEntry_secondReadingOutcome $secondReadingOutcome = null;
    
    /**
     * @var string|null $secondReadingPlate The secondReadingPlate property
    */
    private ?string $secondReadingPlate = null;
    
    /**
     * @var AccessMethodWithRelations_lastAccessLogEntry_status|null $status The status property
    */
    private ?AccessMethodWithRelations_lastAccessLogEntry_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new AccessMethodWithRelations_lastAccessLogEntry and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessMethodWithRelations_lastAccessLogEntry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessMethodWithRelations_lastAccessLogEntry {
        return new AccessMethodWithRelations_lastAccessLogEntry();
    }

    /**
     * Gets the accessMethodId property value. The accessMethodId property
     * @return string|null
    */
    public function getAccessMethodId(): ?string {
        return $this->accessMethodId;
    }

    /**
     * Gets the accessMethodStatus property value. The accessMethodStatus property
     * @return AccessMethodWithRelations_lastAccessLogEntry_accessMethodStatus|null
    */
    public function getAccessMethodStatus(): ?AccessMethodWithRelations_lastAccessLogEntry_accessMethodStatus {
        return $this->accessMethodStatus;
    }

    /**
     * Gets the accessMethodType property value. The accessMethodType property
     * @return AccessMethodWithRelations_lastAccessLogEntry_accessMethodType|null
    */
    public function getAccessMethodType(): ?AccessMethodWithRelations_lastAccessLogEntry_accessMethodType {
        return $this->accessMethodType;
    }

    /**
     * Gets the accessPointId property value. The accessPointId property
     * @return string|null
    */
    public function getAccessPointId(): ?string {
        return $this->accessPointId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
     * Gets the externalUuid property value. The externalUuid property
     * @return string|null
    */
    public function getExternalUuid(): ?string {
        return $this->externalUuid;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'accessMethodStatus' => fn(ParseNode $n) => $o->setAccessMethodStatus($n->getEnumValue(AccessMethodWithRelations_lastAccessLogEntry_accessMethodStatus::class)),
            'accessMethodType' => fn(ParseNode $n) => $o->setAccessMethodType($n->getEnumValue(AccessMethodWithRelations_lastAccessLogEntry_accessMethodType::class)),
            'accessPointId' => fn(ParseNode $n) => $o->setAccessPointId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'externalUuid' => fn(ParseNode $n) => $o->setExternalUuid($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'matchedLprEntryId' => fn(ParseNode $n) => $o->setMatchedLprEntryId($n->getStringValue()),
            'secondReadingAt' => fn(ParseNode $n) => $o->setSecondReadingAt($n->getDateTimeValue()),
            'secondReadingOutcome' => fn(ParseNode $n) => $o->setSecondReadingOutcome($n->getEnumValue(AccessMethodWithRelations_lastAccessLogEntry_secondReadingOutcome::class)),
            'secondReadingPlate' => fn(ParseNode $n) => $o->setSecondReadingPlate($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessMethodWithRelations_lastAccessLogEntry_status::class)),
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
     * Gets the matchedLprEntryId property value. The matchedLprEntryId property
     * @return string|null
    */
    public function getMatchedLprEntryId(): ?string {
        return $this->matchedLprEntryId;
    }

    /**
     * Gets the secondReadingAt property value. The secondReadingAt property
     * @return DateTime|null
    */
    public function getSecondReadingAt(): ?DateTime {
        return $this->secondReadingAt;
    }

    /**
     * Gets the secondReadingOutcome property value. The secondReadingOutcome property
     * @return AccessMethodWithRelations_lastAccessLogEntry_secondReadingOutcome|null
    */
    public function getSecondReadingOutcome(): ?AccessMethodWithRelations_lastAccessLogEntry_secondReadingOutcome {
        return $this->secondReadingOutcome;
    }

    /**
     * Gets the secondReadingPlate property value. The secondReadingPlate property
     * @return string|null
    */
    public function getSecondReadingPlate(): ?string {
        return $this->secondReadingPlate;
    }

    /**
     * Gets the status property value. The status property
     * @return AccessMethodWithRelations_lastAccessLogEntry_status|null
    */
    public function getStatus(): ?AccessMethodWithRelations_lastAccessLogEntry_status {
        return $this->status;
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
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeEnumValue('accessMethodStatus', $this->getAccessMethodStatus());
        $writer->writeEnumValue('accessMethodType', $this->getAccessMethodType());
        $writer->writeStringValue('accessPointId', $this->getAccessPointId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('externalUuid', $this->getExternalUuid());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('matchedLprEntryId', $this->getMatchedLprEntryId());
        $writer->writeDateTimeValue('secondReadingAt', $this->getSecondReadingAt());
        $writer->writeEnumValue('secondReadingOutcome', $this->getSecondReadingOutcome());
        $writer->writeStringValue('secondReadingPlate', $this->getSecondReadingPlate());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('value', $this->getValue());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accessMethodId property value. The accessMethodId property
     * @param string|null $value Value to set for the accessMethodId property.
    */
    public function setAccessMethodId(?string $value): void {
        $this->accessMethodId = $value;
    }

    /**
     * Sets the accessMethodStatus property value. The accessMethodStatus property
     * @param AccessMethodWithRelations_lastAccessLogEntry_accessMethodStatus|null $value Value to set for the accessMethodStatus property.
    */
    public function setAccessMethodStatus(?AccessMethodWithRelations_lastAccessLogEntry_accessMethodStatus $value): void {
        $this->accessMethodStatus = $value;
    }

    /**
     * Sets the accessMethodType property value. The accessMethodType property
     * @param AccessMethodWithRelations_lastAccessLogEntry_accessMethodType|null $value Value to set for the accessMethodType property.
    */
    public function setAccessMethodType(?AccessMethodWithRelations_lastAccessLogEntry_accessMethodType $value): void {
        $this->accessMethodType = $value;
    }

    /**
     * Sets the accessPointId property value. The accessPointId property
     * @param string|null $value Value to set for the accessPointId property.
    */
    public function setAccessPointId(?string $value): void {
        $this->accessPointId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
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
     * Sets the externalUuid property value. The externalUuid property
     * @param string|null $value Value to set for the externalUuid property.
    */
    public function setExternalUuid(?string $value): void {
        $this->externalUuid = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the matchedLprEntryId property value. The matchedLprEntryId property
     * @param string|null $value Value to set for the matchedLprEntryId property.
    */
    public function setMatchedLprEntryId(?string $value): void {
        $this->matchedLprEntryId = $value;
    }

    /**
     * Sets the secondReadingAt property value. The secondReadingAt property
     * @param DateTime|null $value Value to set for the secondReadingAt property.
    */
    public function setSecondReadingAt(?DateTime $value): void {
        $this->secondReadingAt = $value;
    }

    /**
     * Sets the secondReadingOutcome property value. The secondReadingOutcome property
     * @param AccessMethodWithRelations_lastAccessLogEntry_secondReadingOutcome|null $value Value to set for the secondReadingOutcome property.
    */
    public function setSecondReadingOutcome(?AccessMethodWithRelations_lastAccessLogEntry_secondReadingOutcome $value): void {
        $this->secondReadingOutcome = $value;
    }

    /**
     * Sets the secondReadingPlate property value. The secondReadingPlate property
     * @param string|null $value Value to set for the secondReadingPlate property.
    */
    public function setSecondReadingPlate(?string $value): void {
        $this->secondReadingPlate = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param AccessMethodWithRelations_lastAccessLogEntry_status|null $value Value to set for the status property.
    */
    public function setStatus(?AccessMethodWithRelations_lastAccessLogEntry_status $value): void {
        $this->status = $value;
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

    /**
     * Gets the secondReading property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getSecondReading(): mixed {
        return $this->additionalData['secondReading'] ?? null;
    }

    /**
     * Sets the secondReading property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the secondReading property.
    */
    public function setSecondReading(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['secondReading'] = $value;
    }

}
