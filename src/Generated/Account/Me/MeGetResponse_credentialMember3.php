<?php

namespace Tillor\Generated\Account\Me;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MeGetResponse_credentialMember3 implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var MeGetResponse_credentialMember3_method|null $method The method property
    */
    private ?MeGetResponse_credentialMember3_method $method = null;
    
    /**
     * Instantiates a new MeGetResponse_credentialMember3 and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MeGetResponse_credentialMember3
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MeGetResponse_credentialMember3 {
        return new MeGetResponse_credentialMember3();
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
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(MeGetResponse_credentialMember3_method::class)),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return MeGetResponse_credentialMember3_method|null
    */
    public function getMethod(): ?MeGetResponse_credentialMember3_method {
        return $this->method;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('method', $this->getMethod());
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
     * Sets the method property value. The method property
     * @param MeGetResponse_credentialMember3_method|null $value Value to set for the method property.
    */
    public function setMethod(?MeGetResponse_credentialMember3_method $value): void {
        $this->method = $value;
    }

}
