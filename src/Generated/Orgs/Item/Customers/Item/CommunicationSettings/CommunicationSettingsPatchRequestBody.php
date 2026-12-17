<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item\CommunicationSettings;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CommunicationSettingsPatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoVoicemailCalls When enabled, inbound calls from this customer's phone number are rejected by the Voys call plan (NAK) so they end up in voicemail.
    */
    private ?bool $autoVoicemailCalls = null;
    
    /**
     * @var string|null $staticCallDestination Voys account number, internal extension, or phone number. Inbound calls from this customer's phone are routed here. Null disables static routing.
    */
    private ?string $staticCallDestination = null;
    
    /**
     * Instantiates a new CommunicationSettingsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommunicationSettingsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommunicationSettingsPatchRequestBody {
        return new CommunicationSettingsPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoVoicemailCalls property value. When enabled, inbound calls from this customer's phone number are rejected by the Voys call plan (NAK) so they end up in voicemail.
     * @return bool|null
    */
    public function getAutoVoicemailCalls(): ?bool {
        return $this->autoVoicemailCalls;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoVoicemailCalls' => fn(ParseNode $n) => $o->setAutoVoicemailCalls($n->getBooleanValue()),
            'staticCallDestination' => fn(ParseNode $n) => $o->setStaticCallDestination($n->getStringValue()),
        ];
    }

    /**
     * Gets the staticCallDestination property value. Voys account number, internal extension, or phone number. Inbound calls from this customer's phone are routed here. Null disables static routing.
     * @return string|null
    */
    public function getStaticCallDestination(): ?string {
        return $this->staticCallDestination;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoVoicemailCalls', $this->getAutoVoicemailCalls());
        $writer->writeStringValue('staticCallDestination', $this->getStaticCallDestination());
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
     * Sets the autoVoicemailCalls property value. When enabled, inbound calls from this customer's phone number are rejected by the Voys call plan (NAK) so they end up in voicemail.
     * @param bool|null $value Value to set for the autoVoicemailCalls property.
    */
    public function setAutoVoicemailCalls(?bool $value): void {
        $this->autoVoicemailCalls = $value;
    }

    /**
     * Sets the staticCallDestination property value. Voys account number, internal extension, or phone number. Inbound calls from this customer's phone are routed here. Null disables static routing.
     * @param string|null $value Value to set for the staticCallDestination property.
    */
    public function setStaticCallDestination(?string $value): void {
        $this->staticCallDestination = $value;
    }

}
