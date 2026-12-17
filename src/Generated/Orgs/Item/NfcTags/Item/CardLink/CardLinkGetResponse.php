<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\CardLink;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CardLinkGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $ndefUrl The ndefUrl property
    */
    private ?string $ndefUrl = null;
    
    /**
     * @var DateTime|null $ndefUrlSeenAt The ndefUrlSeenAt property
    */
    private ?DateTime $ndefUrlSeenAt = null;
    
    /**
     * @var string|null $personalUrl The personalUrl property
    */
    private ?string $personalUrl = null;
    
    /**
     * Instantiates a new CardLinkGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CardLinkGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CardLinkGetResponse {
        return new CardLinkGetResponse();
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
            'ndefUrl' => fn(ParseNode $n) => $o->setNdefUrl($n->getStringValue()),
            'ndefUrlSeenAt' => fn(ParseNode $n) => $o->setNdefUrlSeenAt($n->getDateTimeValue()),
            'personalUrl' => fn(ParseNode $n) => $o->setPersonalUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the ndefUrl property value. The ndefUrl property
     * @return string|null
    */
    public function getNdefUrl(): ?string {
        return $this->ndefUrl;
    }

    /**
     * Gets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @return DateTime|null
    */
    public function getNdefUrlSeenAt(): ?DateTime {
        return $this->ndefUrlSeenAt;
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
        $writer->writeStringValue('ndefUrl', $this->getNdefUrl());
        $writer->writeDateTimeValue('ndefUrlSeenAt', $this->getNdefUrlSeenAt());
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
     * Sets the ndefUrl property value. The ndefUrl property
     * @param string|null $value Value to set for the ndefUrl property.
    */
    public function setNdefUrl(?string $value): void {
        $this->ndefUrl = $value;
    }

    /**
     * Sets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @param DateTime|null $value Value to set for the ndefUrlSeenAt property.
    */
    public function setNdefUrlSeenAt(?DateTime $value): void {
        $this->ndefUrlSeenAt = $value;
    }

    /**
     * Sets the personalUrl property value. The personalUrl property
     * @param string|null $value Value to set for the personalUrl property.
    */
    public function setPersonalUrl(?string $value): void {
        $this->personalUrl = $value;
    }

}
