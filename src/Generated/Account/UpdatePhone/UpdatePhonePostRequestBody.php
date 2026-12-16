<?php

namespace Tillor\Generated\Account\UpdatePhone;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdatePhonePostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UpdatePhonePostRequestBody_phone|null $phone The phone property
    */
    private ?UpdatePhonePostRequestBody_phone $phone = null;
    
    /**
     * Instantiates a new UpdatePhonePostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdatePhonePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdatePhonePostRequestBody {
        return new UpdatePhonePostRequestBody();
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
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([UpdatePhonePostRequestBody_phone::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the phone property value. The phone property
     * @return UpdatePhonePostRequestBody_phone|null
    */
    public function getPhone(): ?UpdatePhonePostRequestBody_phone {
        return $this->phone;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('phone', $this->getPhone());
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
     * Sets the phone property value. The phone property
     * @param UpdatePhonePostRequestBody_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?UpdatePhonePostRequestBody_phone $value): void {
        $this->phone = $value;
    }

}
