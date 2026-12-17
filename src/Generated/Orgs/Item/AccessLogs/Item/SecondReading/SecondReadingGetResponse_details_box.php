<?php

namespace Tillor\Generated\Orgs\Item\AccessLogs\Item\SecondReading;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SecondReadingGetResponse_details_box implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $x1 The x1 property
    */
    private ?float $x1 = null;
    
    /**
     * @var float|null $x2 The x2 property
    */
    private ?float $x2 = null;
    
    /**
     * @var float|null $y1 The y1 property
    */
    private ?float $y1 = null;
    
    /**
     * @var float|null $y2 The y2 property
    */
    private ?float $y2 = null;
    
    /**
     * Instantiates a new SecondReadingGetResponse_details_box and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SecondReadingGetResponse_details_box
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SecondReadingGetResponse_details_box {
        return new SecondReadingGetResponse_details_box();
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
            'x1' => fn(ParseNode $n) => $o->setX1($n->getFloatValue()),
            'x2' => fn(ParseNode $n) => $o->setX2($n->getFloatValue()),
            'y1' => fn(ParseNode $n) => $o->setY1($n->getFloatValue()),
            'y2' => fn(ParseNode $n) => $o->setY2($n->getFloatValue()),
        ];
    }

    /**
     * Gets the x1 property value. The x1 property
     * @return float|null
    */
    public function getX1(): ?float {
        return $this->x1;
    }

    /**
     * Gets the x2 property value. The x2 property
     * @return float|null
    */
    public function getX2(): ?float {
        return $this->x2;
    }

    /**
     * Gets the y1 property value. The y1 property
     * @return float|null
    */
    public function getY1(): ?float {
        return $this->y1;
    }

    /**
     * Gets the y2 property value. The y2 property
     * @return float|null
    */
    public function getY2(): ?float {
        return $this->y2;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('x1', $this->getX1());
        $writer->writeFloatValue('x2', $this->getX2());
        $writer->writeFloatValue('y1', $this->getY1());
        $writer->writeFloatValue('y2', $this->getY2());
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
     * Sets the x1 property value. The x1 property
     * @param float|null $value Value to set for the x1 property.
    */
    public function setX1(?float $value): void {
        $this->x1 = $value;
    }

    /**
     * Sets the x2 property value. The x2 property
     * @param float|null $value Value to set for the x2 property.
    */
    public function setX2(?float $value): void {
        $this->x2 = $value;
    }

    /**
     * Sets the y1 property value. The y1 property
     * @param float|null $value Value to set for the y1 property.
    */
    public function setY1(?float $value): void {
        $this->y1 = $value;
    }

    /**
     * Sets the y2 property value. The y2 property
     * @param float|null $value Value to set for the y2 property.
    */
    public function setY2(?float $value): void {
        $this->y2 = $value;
    }

}
