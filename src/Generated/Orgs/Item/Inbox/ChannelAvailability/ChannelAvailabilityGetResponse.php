<?php

namespace Tillor\Generated\Orgs\Item\Inbox\ChannelAvailability;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelAvailabilityGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $iNSTAGRAM The INSTAGRAM property
    */
    private ?bool $iNSTAGRAM = null;
    
    /**
     * @var bool|null $mESSENGER The MESSENGER property
    */
    private ?bool $mESSENGER = null;
    
    /**
     * @var bool|null $wEBSITE The WEBSITE property
    */
    private ?bool $wEBSITE = null;
    
    /**
     * @var bool|null $wHATSAPP The WHATSAPP property
    */
    private ?bool $wHATSAPP = null;
    
    /**
     * Instantiates a new ChannelAvailabilityGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelAvailabilityGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelAvailabilityGetResponse {
        return new ChannelAvailabilityGetResponse();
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
            'INSTAGRAM' => fn(ParseNode $n) => $o->setINSTAGRAM($n->getBooleanValue()),
            'MESSENGER' => fn(ParseNode $n) => $o->setMESSENGER($n->getBooleanValue()),
            'WEBSITE' => fn(ParseNode $n) => $o->setWEBSITE($n->getBooleanValue()),
            'WHATSAPP' => fn(ParseNode $n) => $o->setWHATSAPP($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the INSTAGRAM property value. The INSTAGRAM property
     * @return bool|null
    */
    public function getINSTAGRAM(): ?bool {
        return $this->iNSTAGRAM;
    }

    /**
     * Gets the MESSENGER property value. The MESSENGER property
     * @return bool|null
    */
    public function getMESSENGER(): ?bool {
        return $this->mESSENGER;
    }

    /**
     * Gets the WEBSITE property value. The WEBSITE property
     * @return bool|null
    */
    public function getWEBSITE(): ?bool {
        return $this->wEBSITE;
    }

    /**
     * Gets the WHATSAPP property value. The WHATSAPP property
     * @return bool|null
    */
    public function getWHATSAPP(): ?bool {
        return $this->wHATSAPP;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('INSTAGRAM', $this->getINSTAGRAM());
        $writer->writeBooleanValue('MESSENGER', $this->getMESSENGER());
        $writer->writeBooleanValue('WEBSITE', $this->getWEBSITE());
        $writer->writeBooleanValue('WHATSAPP', $this->getWHATSAPP());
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
     * Sets the INSTAGRAM property value. The INSTAGRAM property
     * @param bool|null $value Value to set for the INSTAGRAM property.
    */
    public function setINSTAGRAM(?bool $value): void {
        $this->iNSTAGRAM = $value;
    }

    /**
     * Sets the MESSENGER property value. The MESSENGER property
     * @param bool|null $value Value to set for the MESSENGER property.
    */
    public function setMESSENGER(?bool $value): void {
        $this->mESSENGER = $value;
    }

    /**
     * Sets the WEBSITE property value. The WEBSITE property
     * @param bool|null $value Value to set for the WEBSITE property.
    */
    public function setWEBSITE(?bool $value): void {
        $this->wEBSITE = $value;
    }

    /**
     * Sets the WHATSAPP property value. The WHATSAPP property
     * @param bool|null $value Value to set for the WHATSAPP property.
    */
    public function setWHATSAPP(?bool $value): void {
        $this->wHATSAPP = $value;
    }

}
