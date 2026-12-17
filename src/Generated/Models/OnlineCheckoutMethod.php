<?php

namespace Tillor\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OnlineCheckoutMethod implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OnlineCheckoutMethod_method|null $method The method property
    */
    private ?OnlineCheckoutMethod_method $method = null;
    
    /**
     * @var string|null $providerMethodId The providerMethodId property
    */
    private ?string $providerMethodId = null;
    
    /**
     * Instantiates a new OnlineCheckoutMethod and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OnlineCheckoutMethod
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OnlineCheckoutMethod {
        return new OnlineCheckoutMethod();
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
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(OnlineCheckoutMethod_method::class)),
            'providerMethodId' => fn(ParseNode $n) => $o->setProviderMethodId($n->getStringValue()),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return OnlineCheckoutMethod_method|null
    */
    public function getMethod(): ?OnlineCheckoutMethod_method {
        return $this->method;
    }

    /**
     * Gets the providerMethodId property value. The providerMethodId property
     * @return string|null
    */
    public function getProviderMethodId(): ?string {
        return $this->providerMethodId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('providerMethodId', $this->getProviderMethodId());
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
     * @param OnlineCheckoutMethod_method|null $value Value to set for the method property.
    */
    public function setMethod(?OnlineCheckoutMethod_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the providerMethodId property value. The providerMethodId property
     * @param string|null $value Value to set for the providerMethodId property.
    */
    public function setProviderMethodId(?string $value): void {
        $this->providerMethodId = $value;
    }

}
