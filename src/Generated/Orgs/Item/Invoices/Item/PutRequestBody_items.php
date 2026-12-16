<?php

namespace Tillor\Generated\Orgs\Item\Invoices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PutRequestBody_items implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<PutRequestBody_items_actions>|null $actions The actions property
    */
    private ?array $actions = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountPerUnitWithTax The amountPerUnitWithTax property
    */
    private ?float $amountPerUnitWithTax = null;
    
    /**
     * @var PutRequestBody_items_description|null $description The description property
    */
    private ?PutRequestBody_items_description $description = null;
    
    /**
     * @var string|null $fieldKey The fieldKey property
    */
    private ?string $fieldKey = null;
    
    /**
     * @var PutRequestBody_items_id|null $id The id property
    */
    private ?PutRequestBody_items_id $id = null;
    
    /**
     * @var PutRequestBody_items_parentItemId|null $parentItemId The parentItemId property
    */
    private ?PutRequestBody_items_parentItemId $parentItemId = null;
    
    /**
     * @var PutRequestBody_items_parentItemListIndex|null $parentItemListIndex The parentItemListIndex property
    */
    private ?PutRequestBody_items_parentItemListIndex $parentItemListIndex = null;
    
    /**
     * @var string|null $productId The productId property
    */
    private ?string $productId = null;
    
    /**
     * @var float|null $quantity The quantity property
    */
    private ?float $quantity = null;
    
    /**
     * @var PutRequestBody_items_style|null $style The style property
    */
    private ?PutRequestBody_items_style $style = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var PutRequestBody_items_taxRegime|null $taxRegime The taxRegime property
    */
    private ?PutRequestBody_items_taxRegime $taxRegime = null;
    
    /**
     * Instantiates a new PutRequestBody_items and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody_items {
        return new PutRequestBody_items();
    }

    /**
     * Gets the actions property value. The actions property
     * @return array<PutRequestBody_items_actions>|null
    */
    public function getActions(): ?array {
        return $this->actions;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountPerUnitWithTax property value. The amountPerUnitWithTax property
     * @return float|null
    */
    public function getAmountPerUnitWithTax(): ?float {
        return $this->amountPerUnitWithTax;
    }

    /**
     * Gets the description property value. The description property
     * @return PutRequestBody_items_description|null
    */
    public function getDescription(): ?PutRequestBody_items_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([PutRequestBody_items_actions::class, 'createFromDiscriminatorValue'])),
            'amountPerUnitWithTax' => fn(ParseNode $n) => $o->setAmountPerUnitWithTax($n->getFloatValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([PutRequestBody_items_description::class, 'createFromDiscriminatorValue'])),
            'fieldKey' => fn(ParseNode $n) => $o->setFieldKey($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getObjectValue([PutRequestBody_items_id::class, 'createFromDiscriminatorValue'])),
            'parentItemId' => fn(ParseNode $n) => $o->setParentItemId($n->getObjectValue([PutRequestBody_items_parentItemId::class, 'createFromDiscriminatorValue'])),
            'parentItemListIndex' => fn(ParseNode $n) => $o->setParentItemListIndex($n->getObjectValue([PutRequestBody_items_parentItemListIndex::class, 'createFromDiscriminatorValue'])),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getFloatValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(PutRequestBody_items_style::class)),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'taxRegime' => fn(ParseNode $n) => $o->setTaxRegime($n->getEnumValue(PutRequestBody_items_taxRegime::class)),
        ];
    }

    /**
     * Gets the fieldKey property value. The fieldKey property
     * @return string|null
    */
    public function getFieldKey(): ?string {
        return $this->fieldKey;
    }

    /**
     * Gets the id property value. The id property
     * @return PutRequestBody_items_id|null
    */
    public function getId(): ?PutRequestBody_items_id {
        return $this->id;
    }

    /**
     * Gets the parentItemId property value. The parentItemId property
     * @return PutRequestBody_items_parentItemId|null
    */
    public function getParentItemId(): ?PutRequestBody_items_parentItemId {
        return $this->parentItemId;
    }

    /**
     * Gets the parentItemListIndex property value. The parentItemListIndex property
     * @return PutRequestBody_items_parentItemListIndex|null
    */
    public function getParentItemListIndex(): ?PutRequestBody_items_parentItemListIndex {
        return $this->parentItemListIndex;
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
     * Gets the style property value. The style property
     * @return PutRequestBody_items_style|null
    */
    public function getStyle(): ?PutRequestBody_items_style {
        return $this->style;
    }

    /**
     * Gets the taxPercentage property value. The taxPercentage property
     * @return float|null
    */
    public function getTaxPercentage(): ?float {
        return $this->taxPercentage;
    }

    /**
     * Gets the taxRegime property value. The taxRegime property
     * @return PutRequestBody_items_taxRegime|null
    */
    public function getTaxRegime(): ?PutRequestBody_items_taxRegime {
        return $this->taxRegime;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('actions', $this->getActions());
        $writer->writeFloatValue('amountPerUnitWithTax', $this->getAmountPerUnitWithTax());
        $writer->writeObjectValue('description', $this->getDescription());
        $writer->writeStringValue('fieldKey', $this->getFieldKey());
        $writer->writeObjectValue('id', $this->getId());
        $writer->writeObjectValue('parentItemId', $this->getParentItemId());
        $writer->writeObjectValue('parentItemListIndex', $this->getParentItemListIndex());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeFloatValue('quantity', $this->getQuantity());
        $writer->writeEnumValue('style', $this->getStyle());
        $writer->writeFloatValue('taxPercentage', $this->getTaxPercentage());
        $writer->writeEnumValue('taxRegime', $this->getTaxRegime());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actions property value. The actions property
     * @param array<PutRequestBody_items_actions>|null $value Value to set for the actions property.
    */
    public function setActions(?array $value): void {
        $this->actions = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the amountPerUnitWithTax property value. The amountPerUnitWithTax property
     * @param float|null $value Value to set for the amountPerUnitWithTax property.
    */
    public function setAmountPerUnitWithTax(?float $value): void {
        $this->amountPerUnitWithTax = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param PutRequestBody_items_description|null $value Value to set for the description property.
    */
    public function setDescription(?PutRequestBody_items_description $value): void {
        $this->description = $value;
    }

    /**
     * Sets the fieldKey property value. The fieldKey property
     * @param string|null $value Value to set for the fieldKey property.
    */
    public function setFieldKey(?string $value): void {
        $this->fieldKey = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param PutRequestBody_items_id|null $value Value to set for the id property.
    */
    public function setId(?PutRequestBody_items_id $value): void {
        $this->id = $value;
    }

    /**
     * Sets the parentItemId property value. The parentItemId property
     * @param PutRequestBody_items_parentItemId|null $value Value to set for the parentItemId property.
    */
    public function setParentItemId(?PutRequestBody_items_parentItemId $value): void {
        $this->parentItemId = $value;
    }

    /**
     * Sets the parentItemListIndex property value. The parentItemListIndex property
     * @param PutRequestBody_items_parentItemListIndex|null $value Value to set for the parentItemListIndex property.
    */
    public function setParentItemListIndex(?PutRequestBody_items_parentItemListIndex $value): void {
        $this->parentItemListIndex = $value;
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
     * Sets the style property value. The style property
     * @param PutRequestBody_items_style|null $value Value to set for the style property.
    */
    public function setStyle(?PutRequestBody_items_style $value): void {
        $this->style = $value;
    }

    /**
     * Sets the taxPercentage property value. The taxPercentage property
     * @param float|null $value Value to set for the taxPercentage property.
    */
    public function setTaxPercentage(?float $value): void {
        $this->taxPercentage = $value;
    }

    /**
     * Sets the taxRegime property value. The taxRegime property
     * @param PutRequestBody_items_taxRegime|null $value Value to set for the taxRegime property.
    */
    public function setTaxRegime(?PutRequestBody_items_taxRegime $value): void {
        $this->taxRegime = $value;
    }

}
