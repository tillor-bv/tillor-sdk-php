<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device\Checkout;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CheckoutPostResponse_qrCode implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $height The height property
    */
    private ?float $height = null;
    
    /**
     * @var string|null $src The src property
    */
    private ?string $src = null;
    
    /**
     * @var float|null $width The width property
    */
    private ?float $width = null;
    
    /**
     * Instantiates a new CheckoutPostResponse_qrCode and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CheckoutPostResponse_qrCode
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CheckoutPostResponse_qrCode {
        return new CheckoutPostResponse_qrCode();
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
            'src' => fn(ParseNode $n) => $o->setSrc($n->getStringValue()),
            'width' => fn(ParseNode $n) => $o->setWidth($n->getFloatValue()),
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
     * Gets the src property value. The src property
     * @return string|null
    */
    public function getSrc(): ?string {
        return $this->src;
    }

    /**
     * Gets the width property value. The width property
     * @return float|null
    */
    public function getWidth(): ?float {
        return $this->width;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('height', $this->getHeight());
        $writer->writeStringValue('src', $this->getSrc());
        $writer->writeFloatValue('width', $this->getWidth());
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
     * Sets the src property value. The src property
     * @param string|null $value Value to set for the src property.
    */
    public function setSrc(?string $value): void {
        $this->src = $value;
    }

    /**
     * Sets the width property value. The width property
     * @param float|null $value Value to set for the width property.
    */
    public function setWidth(?float $value): void {
        $this->width = $value;
    }

}
