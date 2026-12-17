<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NfcTagWithRelations_physicalCheckReceipts implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var string|null $actorId The actorId property
    */
    private ?string $actorId = null;
    
    /**
     * @var NfcTagWithRelations_physicalCheckReceipts_actorType|null $actorType The actorType property
    */
    private ?NfcTagWithRelations_physicalCheckReceipts_actorType $actorType = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $checkId The checkId property
    */
    private ?string $checkId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $nfcTagId The nfcTagId property
    */
    private ?string $nfcTagId = null;
    
    /**
     * Instantiates a new NfcTagWithRelations_physicalCheckReceipts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NfcTagWithRelations_physicalCheckReceipts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NfcTagWithRelations_physicalCheckReceipts {
        return new NfcTagWithRelations_physicalCheckReceipts();
    }

    /**
     * Gets the actorId property value. The actorId property
     * @return string|null
    */
    public function getActorId(): ?string {
        return $this->actorId;
    }

    /**
     * Gets the actorType property value. The actorType property
     * @return NfcTagWithRelations_physicalCheckReceipts_actorType|null
    */
    public function getActorType(): ?NfcTagWithRelations_physicalCheckReceipts_actorType {
        return $this->actorType;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkId property value. The checkId property
     * @return string|null
    */
    public function getCheckId(): ?string {
        return $this->checkId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorId' => fn(ParseNode $n) => $o->setActorId($n->getStringValue()),
            'actorType' => fn(ParseNode $n) => $o->setActorType($n->getEnumValue(NfcTagWithRelations_physicalCheckReceipts_actorType::class)),
            'checkId' => fn(ParseNode $n) => $o->setCheckId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'nfcTagId' => fn(ParseNode $n) => $o->setNfcTagId($n->getStringValue()),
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
     * Gets the nfcTagId property value. The nfcTagId property
     * @return string|null
    */
    public function getNfcTagId(): ?string {
        return $this->nfcTagId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('actorId', $this->getActorId());
        $writer->writeEnumValue('actorType', $this->getActorType());
        $writer->writeStringValue('checkId', $this->getCheckId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('nfcTagId', $this->getNfcTagId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorId property value. The actorId property
     * @param string|null $value Value to set for the actorId property.
    */
    public function setActorId(?string $value): void {
        $this->actorId = $value;
    }

    /**
     * Sets the actorType property value. The actorType property
     * @param NfcTagWithRelations_physicalCheckReceipts_actorType|null $value Value to set for the actorType property.
    */
    public function setActorType(?NfcTagWithRelations_physicalCheckReceipts_actorType $value): void {
        $this->actorType = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the checkId property value. The checkId property
     * @param string|null $value Value to set for the checkId property.
    */
    public function setCheckId(?string $value): void {
        $this->checkId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the nfcTagId property value. The nfcTagId property
     * @param string|null $value Value to set for the nfcTagId property.
    */
    public function setNfcTagId(?string $value): void {
        $this->nfcTagId = $value;
    }

}
