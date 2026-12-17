<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\Mandates;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MandatesPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $iban The iban property
    */
    private ?string $iban = null;
    
    /**
     * @var MandatesPostRequestBody_method|null $method The method property
    */
    private ?MandatesPostRequestBody_method $method = null;
    
    /**
     * Instantiates a new MandatesPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandatesPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandatesPostRequestBody {
        return new MandatesPostRequestBody();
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
            'iban' => fn(ParseNode $n) => $o->setIban($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(MandatesPostRequestBody_method::class)),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return string|null
    */
    public function getIban(): ?string {
        return $this->iban;
    }

    /**
     * Gets the method property value. The method property
     * @return MandatesPostRequestBody_method|null
    */
    public function getMethod(): ?MandatesPostRequestBody_method {
        return $this->method;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('iban', $this->getIban());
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
     * Sets the iban property value. The iban property
     * @param string|null $value Value to set for the iban property.
    */
    public function setIban(?string $value): void {
        $this->iban = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param MandatesPostRequestBody_method|null $value Value to set for the method property.
    */
    public function setMethod(?MandatesPostRequestBody_method $value): void {
        $this->method = $value;
    }

}
