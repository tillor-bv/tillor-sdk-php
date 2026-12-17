<?php

namespace Tillor\Generated\Orgs\Item\Meters\Item\Readings;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ReadingsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ReadingsPostRequestBody_reading|null $reading The reading property
    */
    private ?ReadingsPostRequestBody_reading $reading = null;
    
    /**
     * Instantiates a new ReadingsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReadingsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReadingsPostRequestBody {
        return new ReadingsPostRequestBody();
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
            'reading' => fn(ParseNode $n) => $o->setReading($n->getObjectValue([ReadingsPostRequestBody_reading::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the reading property value. The reading property
     * @return ReadingsPostRequestBody_reading|null
    */
    public function getReading(): ?ReadingsPostRequestBody_reading {
        return $this->reading;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('reading', $this->getReading());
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
     * Sets the reading property value. The reading property
     * @param ReadingsPostRequestBody_reading|null $value Value to set for the reading property.
    */
    public function setReading(?ReadingsPostRequestBody_reading $value): void {
        $this->reading = $value;
    }

}
