<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class IntegrationAlarmWithIcyControllerAndMeter implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var IntegrationAlarmWithIcyControllerAndMeter_icyController|null $icyController Only in the response when the request has `include=icyController`.
    */
    private ?IntegrationAlarmWithIcyControllerAndMeter_icyController $icyController = null;
    
    /**
     * @var string|null $icyControllerId The icyControllerId property
    */
    private ?string $icyControllerId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var IntegrationAlarmWithIcyControllerAndMeter_meter|null $meter Only in the response when the request has `include=meter`.
    */
    private ?IntegrationAlarmWithIcyControllerAndMeter_meter $meter = null;
    
    /**
     * @var string|null $meterId The meterId property
    */
    private ?string $meterId = null;
    
    /**
     * @var DateTime|null $resolvedAt The resolvedAt property
    */
    private ?DateTime $resolvedAt = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new IntegrationAlarmWithIcyControllerAndMeter and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return IntegrationAlarmWithIcyControllerAndMeter
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): IntegrationAlarmWithIcyControllerAndMeter {
        return new IntegrationAlarmWithIcyControllerAndMeter();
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
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'icyController' => fn(ParseNode $n) => $o->setIcyController($n->getObjectValue([IntegrationAlarmWithIcyControllerAndMeter_icyController::class, 'createFromDiscriminatorValue'])),
            'icyControllerId' => fn(ParseNode $n) => $o->setIcyControllerId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'meter' => fn(ParseNode $n) => $o->setMeter($n->getObjectValue([IntegrationAlarmWithIcyControllerAndMeter_meter::class, 'createFromDiscriminatorValue'])),
            'meterId' => fn(ParseNode $n) => $o->setMeterId($n->getStringValue()),
            'resolvedAt' => fn(ParseNode $n) => $o->setResolvedAt($n->getDateTimeValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the icyController property value. Only in the response when the request has `include=icyController`.
     * @return IntegrationAlarmWithIcyControllerAndMeter_icyController|null
    */
    public function getIcyController(): ?IntegrationAlarmWithIcyControllerAndMeter_icyController {
        return $this->icyController;
    }

    /**
     * Gets the icyControllerId property value. The icyControllerId property
     * @return string|null
    */
    public function getIcyControllerId(): ?string {
        return $this->icyControllerId;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the meter property value. Only in the response when the request has `include=meter`.
     * @return IntegrationAlarmWithIcyControllerAndMeter_meter|null
    */
    public function getMeter(): ?IntegrationAlarmWithIcyControllerAndMeter_meter {
        return $this->meter;
    }

    /**
     * Gets the meterId property value. The meterId property
     * @return string|null
    */
    public function getMeterId(): ?string {
        return $this->meterId;
    }

    /**
     * Gets the resolvedAt property value. The resolvedAt property
     * @return DateTime|null
    */
    public function getResolvedAt(): ?DateTime {
        return $this->resolvedAt;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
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
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeObjectValue('icyController', $this->getIcyController());
        $writer->writeStringValue('icyControllerId', $this->getIcyControllerId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeObjectValue('meter', $this->getMeter());
        $writer->writeStringValue('meterId', $this->getMeterId());
        $writer->writeDateTimeValue('resolvedAt', $this->getResolvedAt());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the icyController property value. Only in the response when the request has `include=icyController`.
     * @param IntegrationAlarmWithIcyControllerAndMeter_icyController|null $value Value to set for the icyController property.
    */
    public function setIcyController(?IntegrationAlarmWithIcyControllerAndMeter_icyController $value): void {
        $this->icyController = $value;
    }

    /**
     * Sets the icyControllerId property value. The icyControllerId property
     * @param string|null $value Value to set for the icyControllerId property.
    */
    public function setIcyControllerId(?string $value): void {
        $this->icyControllerId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the meter property value. Only in the response when the request has `include=meter`.
     * @param IntegrationAlarmWithIcyControllerAndMeter_meter|null $value Value to set for the meter property.
    */
    public function setMeter(?IntegrationAlarmWithIcyControllerAndMeter_meter $value): void {
        $this->meter = $value;
    }

    /**
     * Sets the meterId property value. The meterId property
     * @param string|null $value Value to set for the meterId property.
    */
    public function setMeterId(?string $value): void {
        $this->meterId = $value;
    }

    /**
     * Sets the resolvedAt property value. The resolvedAt property
     * @param DateTime|null $value Value to set for the resolvedAt property.
    */
    public function setResolvedAt(?DateTime $value): void {
        $this->resolvedAt = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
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
