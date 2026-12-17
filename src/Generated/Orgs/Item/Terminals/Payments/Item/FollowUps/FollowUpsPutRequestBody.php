<?php

namespace Tillor\Generated\Orgs\Item\Terminals\Payments\Item\FollowUps;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FollowUpsPutRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $printA4 The printA4 property
    */
    private ?bool $printA4 = null;
    
    /**
     * @var bool|null $sendEmail The sendEmail property
    */
    private ?bool $sendEmail = null;
    
    /**
     * Instantiates a new FollowUpsPutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FollowUpsPutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FollowUpsPutRequestBody {
        return new FollowUpsPutRequestBody();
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
            'printA4' => fn(ParseNode $n) => $o->setPrintA4($n->getBooleanValue()),
            'sendEmail' => fn(ParseNode $n) => $o->setSendEmail($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the printA4 property value. The printA4 property
     * @return bool|null
    */
    public function getPrintA4(): ?bool {
        return $this->printA4;
    }

    /**
     * Gets the sendEmail property value. The sendEmail property
     * @return bool|null
    */
    public function getSendEmail(): ?bool {
        return $this->sendEmail;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('printA4', $this->getPrintA4());
        $writer->writeBooleanValue('sendEmail', $this->getSendEmail());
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
     * Sets the printA4 property value. The printA4 property
     * @param bool|null $value Value to set for the printA4 property.
    */
    public function setPrintA4(?bool $value): void {
        $this->printA4 = $value;
    }

    /**
     * Sets the sendEmail property value. The sendEmail property
     * @param bool|null $value Value to set for the sendEmail property.
    */
    public function setSendEmail(?bool $value): void {
        $this->sendEmail = $value;
    }

}
