<?php

namespace Tillor\Generated\Orgs\Item\Reservations;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ReservationsPostRequestBody_customer implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $consentToCommunications The consentToCommunications property
    */
    private ?bool $consentToCommunications = null;
    
    /**
     * @var bool|null $consentToMarketing The consentToMarketing property
    */
    private ?bool $consentToMarketing = null;
    
    /**
     * Instantiates a new ReservationsPostRequestBody_customer and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ReservationsPostRequestBody_customer
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ReservationsPostRequestBody_customer {
        return new ReservationsPostRequestBody_customer();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the consentToCommunications property value. The consentToCommunications property
     * @return bool|null
    */
    public function getConsentToCommunications(): ?bool {
        return $this->consentToCommunications;
    }

    /**
     * Gets the consentToMarketing property value. The consentToMarketing property
     * @return bool|null
    */
    public function getConsentToMarketing(): ?bool {
        return $this->consentToMarketing;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'consentToCommunications' => fn(ParseNode $n) => $o->setConsentToCommunications($n->getBooleanValue()),
            'consentToMarketing' => fn(ParseNode $n) => $o->setConsentToMarketing($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('consentToCommunications', $this->getConsentToCommunications());
        $writer->writeBooleanValue('consentToMarketing', $this->getConsentToMarketing());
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
     * Sets the consentToCommunications property value. The consentToCommunications property
     * @param bool|null $value Value to set for the consentToCommunications property.
    */
    public function setConsentToCommunications(?bool $value): void {
        $this->consentToCommunications = $value;
    }

    /**
     * Sets the consentToMarketing property value. The consentToMarketing property
     * @param bool|null $value Value to set for the consentToMarketing property.
    */
    public function setConsentToMarketing(?bool $value): void {
        $this->consentToMarketing = $value;
    }

}
