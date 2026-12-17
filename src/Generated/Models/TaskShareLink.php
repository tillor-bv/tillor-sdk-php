<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskShareLink implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var CreateTaskShareFilter|null $filter The filter property
    */
    private ?CreateTaskShareFilter $filter = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var TaskShareLink_kind|null $kind The kind property
    */
    private ?TaskShareLink_kind $kind = null;
    
    /**
     * @var DateTime|null $revokedAt The revokedAt property
    */
    private ?DateTime $revokedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * @var string|null $webcalUrl The webcalUrl property
    */
    private ?string $webcalUrl = null;
    
    /**
     * Instantiates a new TaskShareLink and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskShareLink
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskShareLink {
        return new TaskShareLink();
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
            'filter' => fn(ParseNode $n) => $o->setFilter($n->getObjectValue([CreateTaskShareFilter::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(TaskShareLink_kind::class)),
            'revokedAt' => fn(ParseNode $n) => $o->setRevokedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
            'webcalUrl' => fn(ParseNode $n) => $o->setWebcalUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the filter property value. The filter property
     * @return CreateTaskShareFilter|null
    */
    public function getFilter(): ?CreateTaskShareFilter {
        return $this->filter;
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
     * @return TaskShareLink_kind|null
    */
    public function getKind(): ?TaskShareLink_kind {
        return $this->kind;
    }

    /**
     * Gets the revokedAt property value. The revokedAt property
     * @return DateTime|null
    */
    public function getRevokedAt(): ?DateTime {
        return $this->revokedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Gets the webcalUrl property value. The webcalUrl property
     * @return string|null
    */
    public function getWebcalUrl(): ?string {
        return $this->webcalUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('filter', $this->getFilter());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeDateTimeValue('revokedAt', $this->getRevokedAt());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeStringValue('webcalUrl', $this->getWebcalUrl());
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
     * Sets the filter property value. The filter property
     * @param CreateTaskShareFilter|null $value Value to set for the filter property.
    */
    public function setFilter(?CreateTaskShareFilter $value): void {
        $this->filter = $value;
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
     * @param TaskShareLink_kind|null $value Value to set for the kind property.
    */
    public function setKind(?TaskShareLink_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the revokedAt property value. The revokedAt property
     * @param DateTime|null $value Value to set for the revokedAt property.
    */
    public function setRevokedAt(?DateTime $value): void {
        $this->revokedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

    /**
     * Sets the webcalUrl property value. The webcalUrl property
     * @param string|null $value Value to set for the webcalUrl property.
    */
    public function setWebcalUrl(?string $value): void {
        $this->webcalUrl = $value;
    }

}
