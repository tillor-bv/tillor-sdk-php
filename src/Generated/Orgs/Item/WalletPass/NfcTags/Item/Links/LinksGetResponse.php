<?php

namespace Tillor\Generated\Orgs\Item\WalletPass\NfcTags\Item\Links;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class LinksGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $appleUrl The appleUrl property
    */
    private ?string $appleUrl = null;
    
    /**
     * @var string|null $googleUrl The googleUrl property
    */
    private ?string $googleUrl = null;
    
    /**
     * @var string|null $personalUrl The personalUrl property
    */
    private ?string $personalUrl = null;
    
    /**
     * Instantiates a new LinksGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LinksGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LinksGetResponse {
        return new LinksGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the appleUrl property value. The appleUrl property
     * @return string|null
    */
    public function getAppleUrl(): ?string {
        return $this->appleUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'appleUrl' => fn(ParseNode $n) => $o->setAppleUrl($n->getStringValue()),
            'googleUrl' => fn(ParseNode $n) => $o->setGoogleUrl($n->getStringValue()),
            'personalUrl' => fn(ParseNode $n) => $o->setPersonalUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the googleUrl property value. The googleUrl property
     * @return string|null
    */
    public function getGoogleUrl(): ?string {
        return $this->googleUrl;
    }

    /**
     * Gets the personalUrl property value. The personalUrl property
     * @return string|null
    */
    public function getPersonalUrl(): ?string {
        return $this->personalUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('appleUrl', $this->getAppleUrl());
        $writer->writeStringValue('googleUrl', $this->getGoogleUrl());
        $writer->writeStringValue('personalUrl', $this->getPersonalUrl());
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
     * Sets the appleUrl property value. The appleUrl property
     * @param string|null $value Value to set for the appleUrl property.
    */
    public function setAppleUrl(?string $value): void {
        $this->appleUrl = $value;
    }

    /**
     * Sets the googleUrl property value. The googleUrl property
     * @param string|null $value Value to set for the googleUrl property.
    */
    public function setGoogleUrl(?string $value): void {
        $this->googleUrl = $value;
    }

    /**
     * Sets the personalUrl property value. The personalUrl property
     * @param string|null $value Value to set for the personalUrl property.
    */
    public function setPersonalUrl(?string $value): void {
        $this->personalUrl = $value;
    }

}
