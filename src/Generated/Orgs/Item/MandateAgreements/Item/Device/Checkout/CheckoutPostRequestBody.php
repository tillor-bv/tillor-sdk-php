<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device\Checkout;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CheckoutPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $consent The consent property
    */
    private ?bool $consent = null;
    
    /**
     * @var CheckoutPostRequestBody_method|null $method The method property
    */
    private ?CheckoutPostRequestBody_method $method = null;
    
    /**
     * @var string|null $signature The signature property
    */
    private ?string $signature = null;
    
    /**
     * @var bool|null $useForUtilityBills The useForUtilityBills property
    */
    private ?bool $useForUtilityBills = null;
    
    /**
     * Instantiates a new CheckoutPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CheckoutPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CheckoutPostRequestBody {
        return new CheckoutPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consent property value. The consent property
     * @return bool|null
    */
    public function getConsent(): ?bool {
        return $this->consent;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'consent' => fn(ParseNode $n) => $o->setConsent($n->getBooleanValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(CheckoutPostRequestBody_method::class)),
            'signature' => fn(ParseNode $n) => $o->setSignature($n->getStringValue()),
            'useForUtilityBills' => fn(ParseNode $n) => $o->setUseForUtilityBills($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return CheckoutPostRequestBody_method|null
    */
    public function getMethod(): ?CheckoutPostRequestBody_method {
        return $this->method;
    }

    /**
     * Gets the signature property value. The signature property
     * @return string|null
    */
    public function getSignature(): ?string {
        return $this->signature;
    }

    /**
     * Gets the useForUtilityBills property value. The useForUtilityBills property
     * @return bool|null
    */
    public function getUseForUtilityBills(): ?bool {
        return $this->useForUtilityBills;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('consent', $this->getConsent());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('signature', $this->getSignature());
        $writer->writeBooleanValue('useForUtilityBills', $this->getUseForUtilityBills());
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
     * Sets the consent property value. The consent property
     * @param bool|null $value Value to set for the consent property.
    */
    public function setConsent(?bool $value): void {
        $this->consent = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param CheckoutPostRequestBody_method|null $value Value to set for the method property.
    */
    public function setMethod(?CheckoutPostRequestBody_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the signature property value. The signature property
     * @param string|null $value Value to set for the signature property.
    */
    public function setSignature(?string $value): void {
        $this->signature = $value;
    }

    /**
     * Sets the useForUtilityBills property value. The useForUtilityBills property
     * @param bool|null $value Value to set for the useForUtilityBills property.
    */
    public function setUseForUtilityBills(?bool $value): void {
        $this->useForUtilityBills = $value;
    }

}
