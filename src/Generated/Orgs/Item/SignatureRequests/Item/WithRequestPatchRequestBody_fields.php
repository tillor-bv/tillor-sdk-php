<?php

namespace Tillor\Generated\Orgs\Item\SignatureRequests\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class WithRequestPatchRequestBody_fields implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $height The height property
    */
    private ?float $height = null;
    
    /**
     * @var WithRequestPatchRequestBody_fields_kind|null $kind The kind property
    */
    private ?WithRequestPatchRequestBody_fields_kind $kind = null;
    
    /**
     * @var WithRequestPatchRequestBody_fields_label|null $label The label property
    */
    private ?WithRequestPatchRequestBody_fields_label $label = null;
    
    /**
     * @var int|null $page The page property
    */
    private ?int $page = null;
    
    /**
     * @var float|null $pageHeightPt The pageHeightPt property
    */
    private ?float $pageHeightPt = null;
    
    /**
     * @var float|null $pageWidthPt The pageWidthPt property
    */
    private ?float $pageWidthPt = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * @var string|null $signerKey The signerKey property
    */
    private ?string $signerKey = null;
    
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
     * Instantiates a new WithRequestPatchRequestBody_fields and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setRequired(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithRequestPatchRequestBody_fields
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithRequestPatchRequestBody_fields {
        return new WithRequestPatchRequestBody_fields();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'height' => fn(ParseNode $n) => $o->setHeight($n->getFloatValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(WithRequestPatchRequestBody_fields_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getObjectValue([WithRequestPatchRequestBody_fields_label::class, 'createFromDiscriminatorValue'])),
            'page' => fn(ParseNode $n) => $o->setPage($n->getIntegerValue()),
            'pageHeightPt' => fn(ParseNode $n) => $o->setPageHeightPt($n->getFloatValue()),
            'pageWidthPt' => fn(ParseNode $n) => $o->setPageWidthPt($n->getFloatValue()),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
            'signerKey' => fn(ParseNode $n) => $o->setSignerKey($n->getStringValue()),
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
     * Gets the kind property value. The kind property
     * @return WithRequestPatchRequestBody_fields_kind|null
    */
    public function getKind(): ?WithRequestPatchRequestBody_fields_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. The label property
     * @return WithRequestPatchRequestBody_fields_label|null
    */
    public function getLabel(): ?WithRequestPatchRequestBody_fields_label {
        return $this->label;
    }

    /**
     * Gets the page property value. The page property
     * @return int|null
    */
    public function getPage(): ?int {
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
     * Gets the required property value. The required property
     * @return bool|null
    */
    public function getRequired(): ?bool {
        return $this->required;
    }

    /**
     * Gets the signerKey property value. The signerKey property
     * @return string|null
    */
    public function getSignerKey(): ?string {
        return $this->signerKey;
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
        $writer->writeFloatValue('height', $this->getHeight());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('label', $this->getLabel());
        $writer->writeIntegerValue('page', $this->getPage());
        $writer->writeFloatValue('pageHeightPt', $this->getPageHeightPt());
        $writer->writeFloatValue('pageWidthPt', $this->getPageWidthPt());
        $writer->writeBooleanValue('required', $this->getRequired());
        $writer->writeStringValue('signerKey', $this->getSignerKey());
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
     * Sets the height property value. The height property
     * @param float|null $value Value to set for the height property.
    */
    public function setHeight(?float $value): void {
        $this->height = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param WithRequestPatchRequestBody_fields_kind|null $value Value to set for the kind property.
    */
    public function setKind(?WithRequestPatchRequestBody_fields_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param WithRequestPatchRequestBody_fields_label|null $value Value to set for the label property.
    */
    public function setLabel(?WithRequestPatchRequestBody_fields_label $value): void {
        $this->label = $value;
    }

    /**
     * Sets the page property value. The page property
     * @param int|null $value Value to set for the page property.
    */
    public function setPage(?int $value): void {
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
     * Sets the required property value. The required property
     * @param bool|null $value Value to set for the required property.
    */
    public function setRequired(?bool $value): void {
        $this->required = $value;
    }

    /**
     * Sets the signerKey property value. The signerKey property
     * @param string|null $value Value to set for the signerKey property.
    */
    public function setSignerKey(?string $value): void {
        $this->signerKey = $value;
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
