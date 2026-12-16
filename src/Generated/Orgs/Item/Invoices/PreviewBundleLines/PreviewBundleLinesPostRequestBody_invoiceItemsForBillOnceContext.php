<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions>|null $actions The actions property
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
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description|null $description The description property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description $description = null;
    
    /**
     * @var string|null $fieldKey The fieldKey property
    */
    private ?string $fieldKey = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_id|null $id The id property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_id $id = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemId|null $parentItemId The parentItemId property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemId $parentItemId = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex|null $parentItemListIndex The parentItemListIndex property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex $parentItemListIndex = null;
    
    /**
     * @var string|null $productId The productId property
    */
    private ?string $productId = null;
    
    /**
     * @var float|null $quantity The quantity property
    */
    private ?float $quantity = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_style|null $style The style property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_style $style = null;
    
    /**
     * @var float|null $taxPercentage The taxPercentage property
    */
    private ?float $taxPercentage = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_taxRegime|null $taxRegime The taxRegime property
    */
    private ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_taxRegime $taxRegime = null;
    
    /**
     * Instantiates a new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext {
        return new PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext();
    }

    /**
     * Gets the actions property value. The actions property
     * @return array<PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions>|null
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
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description|null
    */
    public function getDescription(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actions' => fn(ParseNode $n) => $o->setActions($n->getCollectionOfObjectValues([PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions::class, 'createFromDiscriminatorValue'])),
            'amountPerUnitWithTax' => fn(ParseNode $n) => $o->setAmountPerUnitWithTax($n->getFloatValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getObjectValue([PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description::class, 'createFromDiscriminatorValue'])),
            'fieldKey' => fn(ParseNode $n) => $o->setFieldKey($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getObjectValue([PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_id::class, 'createFromDiscriminatorValue'])),
            'parentItemId' => fn(ParseNode $n) => $o->setParentItemId($n->getObjectValue([PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemId::class, 'createFromDiscriminatorValue'])),
            'parentItemListIndex' => fn(ParseNode $n) => $o->setParentItemListIndex($n->getObjectValue([PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex::class, 'createFromDiscriminatorValue'])),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getFloatValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_style::class)),
            'taxPercentage' => fn(ParseNode $n) => $o->setTaxPercentage($n->getFloatValue()),
            'taxRegime' => fn(ParseNode $n) => $o->setTaxRegime($n->getEnumValue(PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_taxRegime::class)),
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
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_id|null
    */
    public function getId(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_id {
        return $this->id;
    }

    /**
     * Gets the parentItemId property value. The parentItemId property
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemId|null
    */
    public function getParentItemId(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemId {
        return $this->parentItemId;
    }

    /**
     * Gets the parentItemListIndex property value. The parentItemListIndex property
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex|null
    */
    public function getParentItemListIndex(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex {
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
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_style|null
    */
    public function getStyle(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_style {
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
     * @return PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_taxRegime|null
    */
    public function getTaxRegime(): ?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_taxRegime {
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
     * @param array<PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_actions>|null $value Value to set for the actions property.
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
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description|null $value Value to set for the description property.
    */
    public function setDescription(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_description $value): void {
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
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_id|null $value Value to set for the id property.
    */
    public function setId(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_id $value): void {
        $this->id = $value;
    }

    /**
     * Sets the parentItemId property value. The parentItemId property
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemId|null $value Value to set for the parentItemId property.
    */
    public function setParentItemId(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemId $value): void {
        $this->parentItemId = $value;
    }

    /**
     * Sets the parentItemListIndex property value. The parentItemListIndex property
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex|null $value Value to set for the parentItemListIndex property.
    */
    public function setParentItemListIndex(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_parentItemListIndex $value): void {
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
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_style|null $value Value to set for the style property.
    */
    public function setStyle(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_style $value): void {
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
     * @param PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_taxRegime|null $value Value to set for the taxRegime property.
    */
    public function setTaxRegime(?PreviewBundleLinesPostRequestBody_invoiceItemsForBillOnceContext_taxRegime $value): void {
        $this->taxRegime = $value;
    }

}
