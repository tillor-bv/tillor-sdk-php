<?php

namespace Tillor\Generated\Orgs\Item\Invoices\PreviewBundleLines;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewBundleLinesPostRequestBody_existingAnchorSnapshots implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $itemId The itemId property
    */
    private ?string $itemId = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_productId|null $productId The productId property
    */
    private ?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_productId $productId = null;
    
    /**
     * @var float|null $quantity The quantity property
    */
    private ?float $quantity = null;
    
    /**
     * @var PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId|null $terrainId The terrainId property
    */
    private ?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId $terrainId = null;
    
    /**
     * Instantiates a new PreviewBundleLinesPostRequestBody_existingAnchorSnapshots and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewBundleLinesPostRequestBody_existingAnchorSnapshots
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewBundleLinesPostRequestBody_existingAnchorSnapshots {
        return new PreviewBundleLinesPostRequestBody_existingAnchorSnapshots();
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
            'itemId' => fn(ParseNode $n) => $o->setItemId($n->getStringValue()),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getObjectValue([PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_productId::class, 'createFromDiscriminatorValue'])),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getFloatValue()),
            'terrainId' => fn(ParseNode $n) => $o->setTerrainId($n->getObjectValue([PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the itemId property value. The itemId property
     * @return string|null
    */
    public function getItemId(): ?string {
        return $this->itemId;
    }

    /**
     * Gets the productId property value. The productId property
     * @return PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_productId|null
    */
    public function getProductId(): ?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_productId {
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
     * Gets the terrainId property value. The terrainId property
     * @return PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId|null
    */
    public function getTerrainId(): ?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId {
        return $this->terrainId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('itemId', $this->getItemId());
        $writer->writeObjectValue('productId', $this->getProductId());
        $writer->writeFloatValue('quantity', $this->getQuantity());
        $writer->writeObjectValue('terrainId', $this->getTerrainId());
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
     * Sets the itemId property value. The itemId property
     * @param string|null $value Value to set for the itemId property.
    */
    public function setItemId(?string $value): void {
        $this->itemId = $value;
    }

    /**
     * Sets the productId property value. The productId property
     * @param PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_productId|null $value Value to set for the productId property.
    */
    public function setProductId(?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_productId $value): void {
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
     * Sets the terrainId property value. The terrainId property
     * @param PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId|null $value Value to set for the terrainId property.
    */
    public function setTerrainId(?PreviewBundleLinesPostRequestBody_existingAnchorSnapshots_terrainId $value): void {
        $this->terrainId = $value;
    }

}
