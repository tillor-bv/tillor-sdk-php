<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\Item\CardLink;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CardLinkGetResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CardLinkGetResponse_ndefUrl|null $ndefUrl The ndefUrl property
    */
    private ?CardLinkGetResponse_ndefUrl $ndefUrl = null;
    
    /**
     * @var CardLinkGetResponse_ndefUrlSeenAt|null $ndefUrlSeenAt The ndefUrlSeenAt property
    */
    private ?CardLinkGetResponse_ndefUrlSeenAt $ndefUrlSeenAt = null;
    
    /**
     * @var CardLinkGetResponse_personalUrl|null $personalUrl The personalUrl property
    */
    private ?CardLinkGetResponse_personalUrl $personalUrl = null;
    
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
            'ndefUrl' => fn(ParseNode $n) => $o->setNdefUrl($n->getObjectValue([CardLinkGetResponse_ndefUrl::class, 'createFromDiscriminatorValue'])),
            'ndefUrlSeenAt' => fn(ParseNode $n) => $o->setNdefUrlSeenAt($n->getObjectValue([CardLinkGetResponse_ndefUrlSeenAt::class, 'createFromDiscriminatorValue'])),
            'personalUrl' => fn(ParseNode $n) => $o->setPersonalUrl($n->getObjectValue([CardLinkGetResponse_personalUrl::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the ndefUrl property value. The ndefUrl property
     * @return CardLinkGetResponse_ndefUrl|null
    */
    public function getNdefUrl(): ?CardLinkGetResponse_ndefUrl {
        return $this->ndefUrl;
    }

    /**
     * Gets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @return CardLinkGetResponse_ndefUrlSeenAt|null
    */
    public function getNdefUrlSeenAt(): ?CardLinkGetResponse_ndefUrlSeenAt {
        return $this->ndefUrlSeenAt;
    }

    /**
     * Gets the personalUrl property value. The personalUrl property
     * @return CardLinkGetResponse_personalUrl|null
    */
    public function getPersonalUrl(): ?CardLinkGetResponse_personalUrl {
        return $this->personalUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('ndefUrl', $this->getNdefUrl());
        $writer->writeObjectValue('ndefUrlSeenAt', $this->getNdefUrlSeenAt());
        $writer->writeObjectValue('personalUrl', $this->getPersonalUrl());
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
     * @param CardLinkGetResponse_ndefUrl|null $value Value to set for the ndefUrl property.
    */
    public function setNdefUrl(?CardLinkGetResponse_ndefUrl $value): void {
        $this->ndefUrl = $value;
    }

    /**
     * Sets the ndefUrlSeenAt property value. The ndefUrlSeenAt property
     * @param CardLinkGetResponse_ndefUrlSeenAt|null $value Value to set for the ndefUrlSeenAt property.
    */
    public function setNdefUrlSeenAt(?CardLinkGetResponse_ndefUrlSeenAt $value): void {
        $this->ndefUrlSeenAt = $value;
    }

    /**
     * Sets the personalUrl property value. The personalUrl property
     * @param CardLinkGetResponse_personalUrl|null $value Value to set for the personalUrl property.
    */
    public function setPersonalUrl(?CardLinkGetResponse_personalUrl $value): void {
        $this->personalUrl = $value;
    }

}
