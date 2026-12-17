<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device\VerificationCode;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VerificationCodePostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $maskedDestination The maskedDestination property
    */
    private ?string $maskedDestination = null;
    
    /**
     * Instantiates a new VerificationCodePostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VerificationCodePostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VerificationCodePostResponse {
        return new VerificationCodePostResponse();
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
            'maskedDestination' => fn(ParseNode $n) => $o->setMaskedDestination($n->getStringValue()),
        ];
    }

    /**
     * Gets the maskedDestination property value. The maskedDestination property
     * @return string|null
    */
    public function getMaskedDestination(): ?string {
        return $this->maskedDestination;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('maskedDestination', $this->getMaskedDestination());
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
     * Sets the maskedDestination property value. The maskedDestination property
     * @param string|null $value Value to set for the maskedDestination property.
    */
    public function setMaskedDestination(?string $value): void {
        $this->maskedDestination = $value;
    }

}
