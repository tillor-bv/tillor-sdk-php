<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\SelfService\Blocked;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BlockedPutRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $blocked Also takes 1/0, yes/no, on/off, or the bare flag (`?name`) for true.
    */
    private ?bool $blocked = null;
    
    /**
     * @var string|null $verificationCode The verificationCode property
    */
    private ?string $verificationCode = null;
    
    /**
     * Instantiates a new BlockedPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlockedPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlockedPutRequestBody {
        return new BlockedPutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the blocked property value. Also takes 1/0, yes/no, on/off, or the bare flag (`?name`) for true.
     * @return bool|null
    */
    public function getBlocked(): ?bool {
        return $this->blocked;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'blocked' => fn(ParseNode $n) => $o->setBlocked($n->getBooleanValue()),
            'verificationCode' => fn(ParseNode $n) => $o->setVerificationCode($n->getStringValue()),
        ];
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
        $writer->writeBooleanValue('blocked', $this->getBlocked());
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
     * Sets the blocked property value. Also takes 1/0, yes/no, on/off, or the bare flag (`?name`) for true.
     * @param bool|null $value Value to set for the blocked property.
    */
    public function setBlocked(?bool $value): void {
        $this->blocked = $value;
    }

    /**
     * Sets the verificationCode property value. The verificationCode property
     * @param string|null $value Value to set for the verificationCode property.
    */
    public function setVerificationCode(?string $value): void {
        $this->verificationCode = $value;
    }

}
