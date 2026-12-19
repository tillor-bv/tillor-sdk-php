<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskShareSummary implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var TaskShareSummary_kind|null $kind The kind property
    */
    private ?TaskShareSummary_kind $kind = null;
    
    /**
     * @var TaskShareSummary_owner|null $owner The owner property
    */
    private ?TaskShareSummary_owner $owner = null;
    
    /**
     * @var DateTime|null $revokedAt The revokedAt property
    */
    private ?DateTime $revokedAt = null;
    
    /**
     * @var string|null $viewId The viewId property
    */
    private ?string $viewId = null;
    
    /**
     * @var string|null $viewName The viewName property
    */
    private ?string $viewName = null;
    
    /**
     * Instantiates a new TaskShareSummary and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskShareSummary
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskShareSummary {
        return new TaskShareSummary();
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(TaskShareSummary_kind::class)),
            'owner' => fn(ParseNode $n) => $o->setOwner($n->getObjectValue([TaskShareSummary_owner::class, 'createFromDiscriminatorValue'])),
            'revokedAt' => fn(ParseNode $n) => $o->setRevokedAt($n->getDateTimeValue()),
            'viewId' => fn(ParseNode $n) => $o->setViewId($n->getStringValue()),
            'viewName' => fn(ParseNode $n) => $o->setViewName($n->getStringValue()),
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
     * Gets the kind property value. The kind property
     * @return TaskShareSummary_kind|null
    */
    public function getKind(): ?TaskShareSummary_kind {
        return $this->kind;
    }

    /**
     * Gets the owner property value. The owner property
     * @return TaskShareSummary_owner|null
    */
    public function getOwner(): ?TaskShareSummary_owner {
        return $this->owner;
    }

    /**
     * Gets the revokedAt property value. The revokedAt property
     * @return DateTime|null
    */
    public function getRevokedAt(): ?DateTime {
        return $this->revokedAt;
    }

    /**
     * Gets the viewId property value. The viewId property
     * @return string|null
    */
    public function getViewId(): ?string {
        return $this->viewId;
    }

    /**
     * Gets the viewName property value. The viewName property
     * @return string|null
    */
    public function getViewName(): ?string {
        return $this->viewName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('owner', $this->getOwner());
        $writer->writeDateTimeValue('revokedAt', $this->getRevokedAt());
        $writer->writeStringValue('viewId', $this->getViewId());
        $writer->writeStringValue('viewName', $this->getViewName());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param TaskShareSummary_kind|null $value Value to set for the kind property.
    */
    public function setKind(?TaskShareSummary_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the owner property value. The owner property
     * @param TaskShareSummary_owner|null $value Value to set for the owner property.
    */
    public function setOwner(?TaskShareSummary_owner $value): void {
        $this->owner = $value;
    }

    /**
     * Sets the revokedAt property value. The revokedAt property
     * @param DateTime|null $value Value to set for the revokedAt property.
    */
    public function setRevokedAt(?DateTime $value): void {
        $this->revokedAt = $value;
    }

    /**
     * Sets the viewId property value. The viewId property
     * @param string|null $value Value to set for the viewId property.
    */
    public function setViewId(?string $value): void {
        $this->viewId = $value;
    }

    /**
     * Sets the viewName property value. The viewName property
     * @param string|null $value Value to set for the viewName property.
    */
    public function setViewName(?string $value): void {
        $this->viewName = $value;
    }

}
