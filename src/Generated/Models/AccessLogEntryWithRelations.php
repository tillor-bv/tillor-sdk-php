<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AccessLogEntryWithRelations implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var AccessLogEntryWithRelations_accessMethod|null $accessMethod Only in the response when the request has `include=accessMethod`.
    */
    private ?AccessLogEntryWithRelations_accessMethod $accessMethod = null;
    
    /**
     * @var string|null $accessMethodId The accessMethodId property
    */
    private ?string $accessMethodId = null;
    
    /**
     * @var AccessLogEntryWithRelations_accessMethodStatus|null $accessMethodStatus The accessMethodStatus property
    */
    private ?AccessLogEntryWithRelations_accessMethodStatus $accessMethodStatus = null;
    
    /**
     * @var AccessLogEntryWithRelations_accessMethodType|null $accessMethodType The accessMethodType property
    */
    private ?AccessLogEntryWithRelations_accessMethodType $accessMethodType = null;
    
    /**
     * @var AccessLogEntryWithRelations_accessPoint|null $accessPoint Only in the response when the request has `include=accessPoint`.
    */
    private ?AccessLogEntryWithRelations_accessPoint $accessPoint = null;
    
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
     * @var AccessLogEntryWithRelations_customer|null $customer Only in the response when the request has `include=customer`.
    */
    private ?AccessLogEntryWithRelations_customer $customer = null;
    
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
     * @var AccessLogEntryWithRelations_lastForAccessMethod|null $lastForAccessMethod Only in the response when the request has `include=lastForAccessMethod`.
    */
    private ?AccessLogEntryWithRelations_lastForAccessMethod $lastForAccessMethod = null;
    
    /**
     * @var array<AccessLogEntry>|null $matchedByEntries Only in the response when the request has `include=matchedByEntries`.
    */
    private ?array $matchedByEntries = null;
    
    /**
     * @var AccessLogEntryWithRelations_matchedLprEntry|null $matchedLprEntry Only in the response when the request has `include=matchedLprEntry`.
    */
    private ?AccessLogEntryWithRelations_matchedLprEntry $matchedLprEntry = null;
    
    /**
     * @var string|null $matchedLprEntryId The matchedLprEntryId property
    */
    private ?string $matchedLprEntryId = null;
    
    /**
     * @var DateTime|null $secondReadingAt The secondReadingAt property
    */
    private ?DateTime $secondReadingAt = null;
    
    /**
     * @var AccessLogEntryWithRelations_secondReadingOutcome|null $secondReadingOutcome The secondReadingOutcome property
    */
    private ?AccessLogEntryWithRelations_secondReadingOutcome $secondReadingOutcome = null;
    
    /**
     * @var string|null $secondReadingPlate The secondReadingPlate property
    */
    private ?string $secondReadingPlate = null;
    
    /**
     * @var AccessLogEntryWithRelations_status|null $status The status property
    */
    private ?AccessLogEntryWithRelations_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new AccessLogEntryWithRelations and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AccessLogEntryWithRelations
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AccessLogEntryWithRelations {
        return new AccessLogEntryWithRelations();
    }

    /**
     * Gets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @return AccessLogEntryWithRelations_accessMethod|null
    */
    public function getAccessMethod(): ?AccessLogEntryWithRelations_accessMethod {
        return $this->accessMethod;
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
     * @return AccessLogEntryWithRelations_accessMethodStatus|null
    */
    public function getAccessMethodStatus(): ?AccessLogEntryWithRelations_accessMethodStatus {
        return $this->accessMethodStatus;
    }

    /**
     * Gets the accessMethodType property value. The accessMethodType property
     * @return AccessLogEntryWithRelations_accessMethodType|null
    */
    public function getAccessMethodType(): ?AccessLogEntryWithRelations_accessMethodType {
        return $this->accessMethodType;
    }

    /**
     * Gets the accessPoint property value. Only in the response when the request has `include=accessPoint`.
     * @return AccessLogEntryWithRelations_accessPoint|null
    */
    public function getAccessPoint(): ?AccessLogEntryWithRelations_accessPoint {
        return $this->accessPoint;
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
     * Gets the customer property value. Only in the response when the request has `include=customer`.
     * @return AccessLogEntryWithRelations_customer|null
    */
    public function getCustomer(): ?AccessLogEntryWithRelations_customer {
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
            'accessMethod' => fn(ParseNode $n) => $o->setAccessMethod($n->getObjectValue([AccessLogEntryWithRelations_accessMethod::class, 'createFromDiscriminatorValue'])),
            'accessMethodId' => fn(ParseNode $n) => $o->setAccessMethodId($n->getStringValue()),
            'accessMethodStatus' => fn(ParseNode $n) => $o->setAccessMethodStatus($n->getEnumValue(AccessLogEntryWithRelations_accessMethodStatus::class)),
            'accessMethodType' => fn(ParseNode $n) => $o->setAccessMethodType($n->getEnumValue(AccessLogEntryWithRelations_accessMethodType::class)),
            'accessPoint' => fn(ParseNode $n) => $o->setAccessPoint($n->getObjectValue([AccessLogEntryWithRelations_accessPoint::class, 'createFromDiscriminatorValue'])),
            'accessPointId' => fn(ParseNode $n) => $o->setAccessPointId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([AccessLogEntryWithRelations_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'externalUuid' => fn(ParseNode $n) => $o->setExternalUuid($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastForAccessMethod' => fn(ParseNode $n) => $o->setLastForAccessMethod($n->getObjectValue([AccessLogEntryWithRelations_lastForAccessMethod::class, 'createFromDiscriminatorValue'])),
            'matchedByEntries' => fn(ParseNode $n) => $o->setMatchedByEntries($n->getCollectionOfObjectValues([AccessLogEntry::class, 'createFromDiscriminatorValue'])),
            'matchedLprEntry' => fn(ParseNode $n) => $o->setMatchedLprEntry($n->getObjectValue([AccessLogEntryWithRelations_matchedLprEntry::class, 'createFromDiscriminatorValue'])),
            'matchedLprEntryId' => fn(ParseNode $n) => $o->setMatchedLprEntryId($n->getStringValue()),
            'secondReadingAt' => fn(ParseNode $n) => $o->setSecondReadingAt($n->getDateTimeValue()),
            'secondReadingOutcome' => fn(ParseNode $n) => $o->setSecondReadingOutcome($n->getEnumValue(AccessLogEntryWithRelations_secondReadingOutcome::class)),
            'secondReadingPlate' => fn(ParseNode $n) => $o->setSecondReadingPlate($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AccessLogEntryWithRelations_status::class)),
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
     * Gets the lastForAccessMethod property value. Only in the response when the request has `include=lastForAccessMethod`.
     * @return AccessLogEntryWithRelations_lastForAccessMethod|null
    */
    public function getLastForAccessMethod(): ?AccessLogEntryWithRelations_lastForAccessMethod {
        return $this->lastForAccessMethod;
    }

    /**
     * Gets the matchedByEntries property value. Only in the response when the request has `include=matchedByEntries`.
     * @return array<AccessLogEntry>|null
    */
    public function getMatchedByEntries(): ?array {
        return $this->matchedByEntries;
    }

    /**
     * Gets the matchedLprEntry property value. Only in the response when the request has `include=matchedLprEntry`.
     * @return AccessLogEntryWithRelations_matchedLprEntry|null
    */
    public function getMatchedLprEntry(): ?AccessLogEntryWithRelations_matchedLprEntry {
        return $this->matchedLprEntry;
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
     * @return AccessLogEntryWithRelations_secondReadingOutcome|null
    */
    public function getSecondReadingOutcome(): ?AccessLogEntryWithRelations_secondReadingOutcome {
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
     * @return AccessLogEntryWithRelations_status|null
    */
    public function getStatus(): ?AccessLogEntryWithRelations_status {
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
        $writer->writeObjectValue('accessMethod', $this->getAccessMethod());
        $writer->writeStringValue('accessMethodId', $this->getAccessMethodId());
        $writer->writeEnumValue('accessMethodStatus', $this->getAccessMethodStatus());
        $writer->writeEnumValue('accessMethodType', $this->getAccessMethodType());
        $writer->writeObjectValue('accessPoint', $this->getAccessPoint());
        $writer->writeStringValue('accessPointId', $this->getAccessPointId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('externalUuid', $this->getExternalUuid());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('lastForAccessMethod', $this->getLastForAccessMethod());
        $writer->writeCollectionOfObjectValues('matchedByEntries', $this->getMatchedByEntries());
        $writer->writeObjectValue('matchedLprEntry', $this->getMatchedLprEntry());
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
     * Sets the accessMethod property value. Only in the response when the request has `include=accessMethod`.
     * @param AccessLogEntryWithRelations_accessMethod|null $value Value to set for the accessMethod property.
    */
    public function setAccessMethod(?AccessLogEntryWithRelations_accessMethod $value): void {
        $this->accessMethod = $value;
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
     * @param AccessLogEntryWithRelations_accessMethodStatus|null $value Value to set for the accessMethodStatus property.
    */
    public function setAccessMethodStatus(?AccessLogEntryWithRelations_accessMethodStatus $value): void {
        $this->accessMethodStatus = $value;
    }

    /**
     * Sets the accessMethodType property value. The accessMethodType property
     * @param AccessLogEntryWithRelations_accessMethodType|null $value Value to set for the accessMethodType property.
    */
    public function setAccessMethodType(?AccessLogEntryWithRelations_accessMethodType $value): void {
        $this->accessMethodType = $value;
    }

    /**
     * Sets the accessPoint property value. Only in the response when the request has `include=accessPoint`.
     * @param AccessLogEntryWithRelations_accessPoint|null $value Value to set for the accessPoint property.
    */
    public function setAccessPoint(?AccessLogEntryWithRelations_accessPoint $value): void {
        $this->accessPoint = $value;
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
     * Sets the customer property value. Only in the response when the request has `include=customer`.
     * @param AccessLogEntryWithRelations_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?AccessLogEntryWithRelations_customer $value): void {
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
     * Sets the lastForAccessMethod property value. Only in the response when the request has `include=lastForAccessMethod`.
     * @param AccessLogEntryWithRelations_lastForAccessMethod|null $value Value to set for the lastForAccessMethod property.
    */
    public function setLastForAccessMethod(?AccessLogEntryWithRelations_lastForAccessMethod $value): void {
        $this->lastForAccessMethod = $value;
    }

    /**
     * Sets the matchedByEntries property value. Only in the response when the request has `include=matchedByEntries`.
     * @param array<AccessLogEntry>|null $value Value to set for the matchedByEntries property.
    */
    public function setMatchedByEntries(?array $value): void {
        $this->matchedByEntries = $value;
    }

    /**
     * Sets the matchedLprEntry property value. Only in the response when the request has `include=matchedLprEntry`.
     * @param AccessLogEntryWithRelations_matchedLprEntry|null $value Value to set for the matchedLprEntry property.
    */
    public function setMatchedLprEntry(?AccessLogEntryWithRelations_matchedLprEntry $value): void {
        $this->matchedLprEntry = $value;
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
     * @param AccessLogEntryWithRelations_secondReadingOutcome|null $value Value to set for the secondReadingOutcome property.
    */
    public function setSecondReadingOutcome(?AccessLogEntryWithRelations_secondReadingOutcome $value): void {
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
     * @param AccessLogEntryWithRelations_status|null $value Value to set for the status property.
    */
    public function setStatus(?AccessLogEntryWithRelations_status $value): void {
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
