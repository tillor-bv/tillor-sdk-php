<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class MandateAgreementsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var MandateAgreementsPostRequestBody_delivery|null $delivery The delivery property
    */
    private ?MandateAgreementsPostRequestBody_delivery $delivery = null;
    
    /**
     * @var string|null $iban The iban property
    */
    private ?string $iban = null;
    
    /**
     * Instantiates a new MandateAgreementsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDelivery(new MandateAgreementsPostRequestBody_delivery('email'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MandateAgreementsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MandateAgreementsPostRequestBody {
        return new MandateAgreementsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the delivery property value. The delivery property
     * @return MandateAgreementsPostRequestBody_delivery|null
    */
    public function getDelivery(): ?MandateAgreementsPostRequestBody_delivery {
        return $this->delivery;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'delivery' => fn(ParseNode $n) => $o->setDelivery($n->getEnumValue(MandateAgreementsPostRequestBody_delivery::class)),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getStringValue()),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return string|null
    */
    public function getIban(): ?string {
        return $this->iban;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeEnumValue('delivery', $this->getDelivery());
        $writer->writeStringValue('iban', $this->getIban());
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
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the delivery property value. The delivery property
     * @param MandateAgreementsPostRequestBody_delivery|null $value Value to set for the delivery property.
    */
    public function setDelivery(?MandateAgreementsPostRequestBody_delivery $value): void {
        $this->delivery = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param string|null $value Value to set for the iban property.
    */
    public function setIban(?string $value): void {
        $this->iban = $value;
    }

}
