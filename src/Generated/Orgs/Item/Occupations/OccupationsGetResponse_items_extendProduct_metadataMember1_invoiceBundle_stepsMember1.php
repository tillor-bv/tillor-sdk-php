<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $formula The formula property
    */
    private ?string $formula = null;
    
    /**
     * @var string|null $stepKind The stepKind property
    */
    private ?string $stepKind = null;
    
    /**
     * @var OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1_style|null $style The style property
    */
    private ?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1_style $style = null;
    
    /**
     * Instantiates a new OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1 {
        return new OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'formula' => fn(ParseNode $n) => $o->setFormula($n->getStringValue()),
            'stepKind' => fn(ParseNode $n) => $o->setStepKind($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1_style::class)),
        ];
    }

    /**
     * Gets the formula property value. The formula property
     * @return string|null
    */
    public function getFormula(): ?string {
        return $this->formula;
    }

    /**
     * Gets the stepKind property value. The stepKind property
     * @return string|null
    */
    public function getStepKind(): ?string {
        return $this->stepKind;
    }

    /**
     * Gets the style property value. The style property
     * @return OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1_style|null
    */
    public function getStyle(): ?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1_style {
        return $this->style;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('formula', $this->getFormula());
        $writer->writeStringValue('stepKind', $this->getStepKind());
        $writer->writeEnumValue('style', $this->getStyle());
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
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the formula property value. The formula property
     * @param string|null $value Value to set for the formula property.
    */
    public function setFormula(?string $value): void {
        $this->formula = $value;
    }

    /**
     * Sets the stepKind property value. The stepKind property
     * @param string|null $value Value to set for the stepKind property.
    */
    public function setStepKind(?string $value): void {
        $this->stepKind = $value;
    }

    /**
     * Sets the style property value. The style property
     * @param OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1_style|null $value Value to set for the style property.
    */
    public function setStyle(?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember1_style $value): void {
        $this->style = $value;
    }

}
