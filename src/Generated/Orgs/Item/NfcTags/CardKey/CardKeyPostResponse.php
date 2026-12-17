<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\CardKey;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CardKeyPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $keyScheme The keyScheme property
    */
    private ?string $keyScheme = null;
    
    /**
     * @var int|null $keyVersion The keyVersion property
    */
    private ?int $keyVersion = null;
    
    /**
     * @var string|null $uid The uid property
    */
    private ?string $uid = null;
    
    /**
     * Instantiates a new CardKeyPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CardKeyPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CardKeyPostResponse {
        return new CardKeyPostResponse();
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
            'keyScheme' => fn(ParseNode $n) => $o->setKeyScheme($n->getStringValue()),
            'keyVersion' => fn(ParseNode $n) => $o->setKeyVersion($n->getIntegerValue()),
            'uid' => fn(ParseNode $n) => $o->setUid($n->getStringValue()),
        ];
    }

    /**
     * Gets the keyScheme property value. The keyScheme property
     * @return string|null
    */
    public function getKeyScheme(): ?string {
        return $this->keyScheme;
    }

    /**
     * Gets the keyVersion property value. The keyVersion property
     * @return int|null
    */
    public function getKeyVersion(): ?int {
        return $this->keyVersion;
    }

    /**
     * Gets the uid property value. The uid property
     * @return string|null
    */
    public function getUid(): ?string {
        return $this->uid;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('keyScheme', $this->getKeyScheme());
        $writer->writeIntegerValue('keyVersion', $this->getKeyVersion());
        $writer->writeStringValue('uid', $this->getUid());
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
     * Sets the keyScheme property value. The keyScheme property
     * @param string|null $value Value to set for the keyScheme property.
    */
    public function setKeyScheme(?string $value): void {
        $this->keyScheme = $value;
    }

    /**
     * Sets the keyVersion property value. The keyVersion property
     * @param int|null $value Value to set for the keyVersion property.
    */
    public function setKeyVersion(?int $value): void {
        $this->keyVersion = $value;
    }

    /**
     * Sets the uid property value. The uid property
     * @param string|null $value Value to set for the uid property.
    */
    public function setUid(?string $value): void {
        $this->uid = $value;
    }

}
