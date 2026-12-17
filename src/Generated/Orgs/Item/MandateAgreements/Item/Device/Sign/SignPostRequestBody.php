<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device\Sign;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SignPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $iban The iban property
    */
    private ?string $iban = null;
    
    /**
     * @var string|null $signature The signature property
    */
    private ?string $signature = null;
    
    /**
     * @var bool|null $useForUtilityBills The useForUtilityBills property
    */
    private ?bool $useForUtilityBills = null;
    
    /**
     * @var string|null $verificationCode The verificationCode property
    */
    private ?string $verificationCode = null;
    
    /**
     * Instantiates a new SignPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SignPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SignPostRequestBody {
        return new SignPostRequestBody();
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
            'iban' => fn(ParseNode $n) => $o->setIban($n->getStringValue()),
            'signature' => fn(ParseNode $n) => $o->setSignature($n->getStringValue()),
            'useForUtilityBills' => fn(ParseNode $n) => $o->setUseForUtilityBills($n->getBooleanValue()),
            'verificationCode' => fn(ParseNode $n) => $o->setVerificationCode($n->getStringValue()),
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
     * Gets the verificationCode property value. The verificationCode property
     * @return string|null
    */
    public function getVerificationCode(): ?string {
        return $this->verificationCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('consent', $this->getConsent());
        $writer->writeStringValue('iban', $this->getIban());
        $writer->writeStringValue('signature', $this->getSignature());
        $writer->writeBooleanValue('useForUtilityBills', $this->getUseForUtilityBills());
        $writer->writeStringValue('verificationCode', $this->getVerificationCode());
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
     * Sets the iban property value. The iban property
     * @param string|null $value Value to set for the iban property.
    */
    public function setIban(?string $value): void {
        $this->iban = $value;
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

    /**
     * Sets the verificationCode property value. The verificationCode property
     * @param string|null $value Value to set for the verificationCode property.
    */
    public function setVerificationCode(?string $value): void {
        $this->verificationCode = $value;
    }

}
