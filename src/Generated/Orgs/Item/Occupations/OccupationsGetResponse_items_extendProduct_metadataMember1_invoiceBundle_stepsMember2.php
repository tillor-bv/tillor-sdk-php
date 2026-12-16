<?php

namespace Tillor\Generated\Orgs\Item\Occupations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2 implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $billOncePerInvoice The billOncePerInvoice property
    */
    private ?bool $billOncePerInvoice = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_extendAccessMethod|null $extendAccessMethod The extendAccessMethod property
    */
    private ?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_extendAccessMethod $extendAccessMethod = null;
    
    /**
     * @var string|null $formula The formula property
    */
    private ?string $formula = null;
    
    /**
     * @var string|null $productId The productId property
    */
    private ?string $productId = null;
    
    /**
     * @var float|null $quantity The quantity property
    */
    private ?float $quantity = null;
    
    /**
     * @var string|null $quantityScale The quantityScale property
    */
    private ?string $quantityScale = null;
    
    /**
     * @var OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_style|null $style The style property
    */
    private ?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_style $style = null;
    
    /**
     * Instantiates a new OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setQuantity(1);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2 {
        return new OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billOncePerInvoice property value. The billOncePerInvoice property
     * @return bool|null
    */
    public function getBillOncePerInvoice(): ?bool {
        return $this->billOncePerInvoice;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the extendAccessMethod property value. The extendAccessMethod property
     * @return OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_extendAccessMethod|null
    */
    public function getExtendAccessMethod(): ?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_extendAccessMethod {
        return $this->extendAccessMethod;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billOncePerInvoice' => fn(ParseNode $n) => $o->setBillOncePerInvoice($n->getBooleanValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'extendAccessMethod' => fn(ParseNode $n) => $o->setExtendAccessMethod($n->getObjectValue([OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_extendAccessMethod::class, 'createFromDiscriminatorValue'])),
            'formula' => fn(ParseNode $n) => $o->setFormula($n->getStringValue()),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getFloatValue()),
            'quantityScale' => fn(ParseNode $n) => $o->setQuantityScale($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_style::class)),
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
     * Gets the productId property value. The productId property
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return float|null
    */
    public function getQuantity(): ?float {
        return $this->quantity;
    }

    /**
     * Gets the quantityScale property value. The quantityScale property
     * @return string|null
    */
    public function getQuantityScale(): ?string {
        return $this->quantityScale;
    }

    /**
     * Gets the style property value. The style property
     * @return OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_style|null
    */
    public function getStyle(): ?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_style {
        return $this->style;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('billOncePerInvoice', $this->getBillOncePerInvoice());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('extendAccessMethod', $this->getExtendAccessMethod());
        $writer->writeStringValue('formula', $this->getFormula());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeFloatValue('quantity', $this->getQuantity());
        $writer->writeStringValue('quantityScale', $this->getQuantityScale());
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
     * Sets the billOncePerInvoice property value. The billOncePerInvoice property
     * @param bool|null $value Value to set for the billOncePerInvoice property.
    */
    public function setBillOncePerInvoice(?bool $value): void {
        $this->billOncePerInvoice = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the extendAccessMethod property value. The extendAccessMethod property
     * @param OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_extendAccessMethod|null $value Value to set for the extendAccessMethod property.
    */
    public function setExtendAccessMethod(?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_extendAccessMethod $value): void {
        $this->extendAccessMethod = $value;
    }

    /**
     * Sets the formula property value. The formula property
     * @param string|null $value Value to set for the formula property.
    */
    public function setFormula(?string $value): void {
        $this->formula = $value;
    }

    /**
     * Sets the productId property value. The productId property
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param float|null $value Value to set for the quantity property.
    */
    public function setQuantity(?float $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the quantityScale property value. The quantityScale property
     * @param string|null $value Value to set for the quantityScale property.
    */
    public function setQuantityScale(?string $value): void {
        $this->quantityScale = $value;
    }

    /**
     * Sets the style property value. The style property
     * @param OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_style|null $value Value to set for the style property.
    */
    public function setStyle(?OccupationsGetResponse_items_extendProduct_metadataMember1_invoiceBundle_stepsMember2_style $value): void {
        $this->style = $value;
    }

}
