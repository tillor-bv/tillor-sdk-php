<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SignatureField implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var float|null $height The height property
    */
    private ?float $height = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var SignatureField_kind|null $kind The kind property
    */
    private ?SignatureField_kind $kind = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var float|null $page The page property
    */
    private ?float $page = null;
    
    /**
     * @var float|null $pageHeightPt The pageHeightPt property
    */
    private ?float $pageHeightPt = null;
    
    /**
     * @var float|null $pageWidthPt The pageWidthPt property
    */
    private ?float $pageWidthPt = null;
    
    /**
     * @var string|null $requestId The requestId property
    */
    private ?string $requestId = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var string|null $signerId The signerId property
    */
    private ?string $signerId = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * @var float|null $width The width property
    */
    private ?float $width = null;
    
    /**
     * @var float|null $x The x property
    */
    private ?float $x = null;
    
    /**
     * @var float|null $y The y property
    */
    private ?float $y = null;
    
    /**
     * Instantiates a new SignatureField and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SignatureField
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SignatureField {
        return new SignatureField();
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
            'height' => fn(ParseNode $n) => $o->setHeight($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SignatureField_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'page' => fn(ParseNode $n) => $o->setPage($n->getFloatValue()),
            'pageHeightPt' => fn(ParseNode $n) => $o->setPageHeightPt($n->getFloatValue()),
            'pageWidthPt' => fn(ParseNode $n) => $o->setPageWidthPt($n->getFloatValue()),
            'requestId' => fn(ParseNode $n) => $o->setRequestId($n->getStringValue()),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'signerId' => fn(ParseNode $n) => $o->setSignerId($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
            'width' => fn(ParseNode $n) => $o->setWidth($n->getFloatValue()),
            'x' => fn(ParseNode $n) => $o->setX($n->getFloatValue()),
            'y' => fn(ParseNode $n) => $o->setY($n->getFloatValue()),
        ];
    }

    /**
     * Gets the height property value. The height property
     * @return float|null
    */
    public function getHeight(): ?float {
        return $this->height;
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
     * @return SignatureField_kind|null
    */
    public function getKind(): ?SignatureField_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the page property value. The page property
     * @return float|null
    */
    public function getPage(): ?float {
        return $this->page;
    }

    /**
     * Gets the pageHeightPt property value. The pageHeightPt property
     * @return float|null
    */
    public function getPageHeightPt(): ?float {
        return $this->pageHeightPt;
    }

    /**
     * Gets the pageWidthPt property value. The pageWidthPt property
     * @return float|null
    */
    public function getPageWidthPt(): ?float {
        return $this->pageWidthPt;
    }

    /**
     * Gets the requestId property value. The requestId property
     * @return string|null
    */
    public function getRequestId(): ?string {
        return $this->requestId;
    }

    /**
     * Gets the required property value. The required property
     * @return bool|null
    */
    public function getRequired(): ?bool {
        return $this->required;
    }

    /**
     * Gets the signerId property value. The signerId property
     * @return string|null
    */
    public function getSignerId(): ?string {
        return $this->signerId;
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
     * Gets the width property value. The width property
     * @return float|null
    */
    public function getWidth(): ?float {
        return $this->width;
    }

    /**
     * Gets the x property value. The x property
     * @return float|null
    */
    public function getX(): ?float {
        return $this->x;
    }

    /**
     * Gets the y property value. The y property
     * @return float|null
    */
    public function getY(): ?float {
        return $this->y;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('height', $this->getHeight());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('page', $this->getPage());
        $writer->writeFloatValue('pageHeightPt', $this->getPageHeightPt());
        $writer->writeFloatValue('pageWidthPt', $this->getPageWidthPt());
        $writer->writeStringValue('requestId', $this->getRequestId());
        $writer->writeBooleanValue('required', $this->getRequired());
        $writer->writeStringValue('signerId', $this->getSignerId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('value', $this->getValue());
        $writer->writeFloatValue('width', $this->getWidth());
        $writer->writeFloatValue('x', $this->getX());
        $writer->writeFloatValue('y', $this->getY());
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
     * Sets the height property value. The height property
     * @param float|null $value Value to set for the height property.
    */
    public function setHeight(?float $value): void {
        $this->height = $value;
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
     * @param SignatureField_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SignatureField_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the page property value. The page property
     * @param float|null $value Value to set for the page property.
    */
    public function setPage(?float $value): void {
        $this->page = $value;
    }

    /**
     * Sets the pageHeightPt property value. The pageHeightPt property
     * @param float|null $value Value to set for the pageHeightPt property.
    */
    public function setPageHeightPt(?float $value): void {
        $this->pageHeightPt = $value;
    }

    /**
     * Sets the pageWidthPt property value. The pageWidthPt property
     * @param float|null $value Value to set for the pageWidthPt property.
    */
    public function setPageWidthPt(?float $value): void {
        $this->pageWidthPt = $value;
    }

    /**
     * Sets the requestId property value. The requestId property
     * @param string|null $value Value to set for the requestId property.
    */
    public function setRequestId(?string $value): void {
        $this->requestId = $value;
    }

    /**
     * Sets the required property value. The required property
     * @param bool|null $value Value to set for the required property.
    */
    public function setRequired(?bool $value): void {
        $this->required = $value;
    }

    /**
     * Sets the signerId property value. The signerId property
     * @param string|null $value Value to set for the signerId property.
    */
    public function setSignerId(?string $value): void {
        $this->signerId = $value;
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
     * Sets the width property value. The width property
     * @param float|null $value Value to set for the width property.
    */
    public function setWidth(?float $value): void {
        $this->width = $value;
    }

    /**
     * Sets the x property value. The x property
     * @param float|null $value Value to set for the x property.
    */
    public function setX(?float $value): void {
        $this->x = $value;
    }

    /**
     * Sets the y property value. The y property
     * @param float|null $value Value to set for the y property.
    */
    public function setY(?float $value): void {
        $this->y = $value;
    }

}
