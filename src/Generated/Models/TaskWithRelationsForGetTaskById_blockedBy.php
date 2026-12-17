<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskWithRelationsForGetTaskById_blockedBy implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $blockedTaskId The blockedTaskId property
    */
    private ?string $blockedTaskId = null;
    
    /**
     * @var string|null $blockerTaskId The blockerTaskId property
    */
    private ?string $blockerTaskId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * Instantiates a new TaskWithRelationsForGetTaskById_blockedBy and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskWithRelationsForGetTaskById_blockedBy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskWithRelationsForGetTaskById_blockedBy {
        return new TaskWithRelationsForGetTaskById_blockedBy();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blockedTaskId property value. The blockedTaskId property
     * @return string|null
    */
    public function getBlockedTaskId(): ?string {
        return $this->blockedTaskId;
    }

    /**
     * Gets the blockerTaskId property value. The blockerTaskId property
     * @return string|null
    */
    public function getBlockerTaskId(): ?string {
        return $this->blockerTaskId;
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
            'blockedTaskId' => fn(ParseNode $n) => $o->setBlockedTaskId($n->getStringValue()),
            'blockerTaskId' => fn(ParseNode $n) => $o->setBlockerTaskId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('blockedTaskId', $this->getBlockedTaskId());
        $writer->writeStringValue('blockerTaskId', $this->getBlockerTaskId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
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
     * Sets the blockedTaskId property value. The blockedTaskId property
     * @param string|null $value Value to set for the blockedTaskId property.
    */
    public function setBlockedTaskId(?string $value): void {
        $this->blockedTaskId = $value;
    }

    /**
     * Sets the blockerTaskId property value. The blockerTaskId property
     * @param string|null $value Value to set for the blockerTaskId property.
    */
    public function setBlockerTaskId(?string $value): void {
        $this->blockerTaskId = $value;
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

}
