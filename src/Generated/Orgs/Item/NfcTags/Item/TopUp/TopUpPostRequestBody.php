<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\TopUp;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TopUpPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var TopUpPostRequestBody_method|null $method The method property
    */
    private ?TopUpPostRequestBody_method $method = null;
    
    /**
     * @var string|null $topupId The topupId property
    */
    private ?string $topupId = null;
    
    /**
     * @var string|null $verificationCode The verificationCode property
    */
    private ?string $verificationCode = null;
    
    /**
     * Instantiates a new TopUpPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TopUpPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TopUpPostRequestBody {
        return new TopUpPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(TopUpPostRequestBody_method::class)),
            'topupId' => fn(ParseNode $n) => $o->setTopupId($n->getStringValue()),
            'verificationCode' => fn(ParseNode $n) => $o->setVerificationCode($n->getStringValue()),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return TopUpPostRequestBody_method|null
    */
    public function getMethod(): ?TopUpPostRequestBody_method {
        return $this->method;
    }

    /**
     * Gets the topupId property value. The topupId property
     * @return string|null
    */
    public function getTopupId(): ?string {
        return $this->topupId;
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
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('topupId', $this->getTopupId());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param TopUpPostRequestBody_method|null $value Value to set for the method property.
    */
    public function setMethod(?TopUpPostRequestBody_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the topupId property value. The topupId property
     * @param string|null $value Value to set for the topupId property.
    */
    public function setTopupId(?string $value): void {
        $this->topupId = $value;
    }

    /**
     * Sets the verificationCode property value. The verificationCode property
     * @param string|null $value Value to set for the verificationCode property.
    */
    public function setVerificationCode(?string $value): void {
        $this->verificationCode = $value;
    }

}
