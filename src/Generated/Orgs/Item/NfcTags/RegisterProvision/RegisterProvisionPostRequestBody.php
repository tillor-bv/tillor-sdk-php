<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\RegisterProvision;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RegisterProvisionPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $cardKeyHex The cardKeyHex property
    */
    private ?string $cardKeyHex = null;
    
    /**
     * @var RegisterProvisionPostRequestBody_cardProtection|null $cardProtection The cardProtection property
    */
    private ?RegisterProvisionPostRequestBody_cardProtection $cardProtection = null;
    
    /**
     * @var string|null $installationId The installationId property
    */
    private ?string $installationId = null;
    
    /**
     * @var RegisterProvisionPostRequestBody_ndefUrl|null $ndefUrl The ndefUrl property
    */
    private ?RegisterProvisionPostRequestBody_ndefUrl $ndefUrl = null;
    
    /**
     * @var RegisterProvisionPostRequestBody_provisionOutcome|null $provisionOutcome The provisionOutcome property
    */
    private ?RegisterProvisionPostRequestBody_provisionOutcome $provisionOutcome = null;
    
    /**
     * @var RegisterProvisionPostRequestBody_provisionSource|null $provisionSource The provisionSource property
    */
    private ?RegisterProvisionPostRequestBody_provisionSource $provisionSource = null;
    
    /**
     * @var string|null $uid The uid property
    */
    private ?string $uid = null;
    
    /**
     * Instantiates a new RegisterProvisionPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RegisterProvisionPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RegisterProvisionPostRequestBody {
        return new RegisterProvisionPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the cardKeyHex property value. The cardKeyHex property
     * @return string|null
    */
    public function getCardKeyHex(): ?string {
        return $this->cardKeyHex;
    }

    /**
     * Gets the cardProtection property value. The cardProtection property
     * @return RegisterProvisionPostRequestBody_cardProtection|null
    */
    public function getCardProtection(): ?RegisterProvisionPostRequestBody_cardProtection {
        return $this->cardProtection;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'cardKeyHex' => fn(ParseNode $n) => $o->setCardKeyHex($n->getStringValue()),
            'cardProtection' => fn(ParseNode $n) => $o->setCardProtection($n->getEnumValue(RegisterProvisionPostRequestBody_cardProtection::class)),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getStringValue()),
            'ndefUrl' => fn(ParseNode $n) => $o->setNdefUrl($n->getObjectValue([RegisterProvisionPostRequestBody_ndefUrl::class, 'createFromDiscriminatorValue'])),
            'provisionOutcome' => fn(ParseNode $n) => $o->setProvisionOutcome($n->getEnumValue(RegisterProvisionPostRequestBody_provisionOutcome::class)),
            'provisionSource' => fn(ParseNode $n) => $o->setProvisionSource($n->getEnumValue(RegisterProvisionPostRequestBody_provisionSource::class)),
            'uid' => fn(ParseNode $n) => $o->setUid($n->getStringValue()),
        ];
    }

    /**
     * Gets the installationId property value. The installationId property
     * @return string|null
    */
    public function getInstallationId(): ?string {
        return $this->installationId;
    }

    /**
     * Gets the ndefUrl property value. The ndefUrl property
     * @return RegisterProvisionPostRequestBody_ndefUrl|null
    */
    public function getNdefUrl(): ?RegisterProvisionPostRequestBody_ndefUrl {
        return $this->ndefUrl;
    }

    /**
     * Gets the provisionOutcome property value. The provisionOutcome property
     * @return RegisterProvisionPostRequestBody_provisionOutcome|null
    */
    public function getProvisionOutcome(): ?RegisterProvisionPostRequestBody_provisionOutcome {
        return $this->provisionOutcome;
    }

    /**
     * Gets the provisionSource property value. The provisionSource property
     * @return RegisterProvisionPostRequestBody_provisionSource|null
    */
    public function getProvisionSource(): ?RegisterProvisionPostRequestBody_provisionSource {
        return $this->provisionSource;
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
        $writer->writeStringValue('cardKeyHex', $this->getCardKeyHex());
        $writer->writeEnumValue('cardProtection', $this->getCardProtection());
        $writer->writeStringValue('installationId', $this->getInstallationId());
        $writer->writeObjectValue('ndefUrl', $this->getNdefUrl());
        $writer->writeEnumValue('provisionOutcome', $this->getProvisionOutcome());
        $writer->writeEnumValue('provisionSource', $this->getProvisionSource());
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
     * Sets the cardKeyHex property value. The cardKeyHex property
     * @param string|null $value Value to set for the cardKeyHex property.
    */
    public function setCardKeyHex(?string $value): void {
        $this->cardKeyHex = $value;
    }

    /**
     * Sets the cardProtection property value. The cardProtection property
     * @param RegisterProvisionPostRequestBody_cardProtection|null $value Value to set for the cardProtection property.
    */
    public function setCardProtection(?RegisterProvisionPostRequestBody_cardProtection $value): void {
        $this->cardProtection = $value;
    }

    /**
     * Sets the installationId property value. The installationId property
     * @param string|null $value Value to set for the installationId property.
    */
    public function setInstallationId(?string $value): void {
        $this->installationId = $value;
    }

    /**
     * Sets the ndefUrl property value. The ndefUrl property
     * @param RegisterProvisionPostRequestBody_ndefUrl|null $value Value to set for the ndefUrl property.
    */
    public function setNdefUrl(?RegisterProvisionPostRequestBody_ndefUrl $value): void {
        $this->ndefUrl = $value;
    }

    /**
     * Sets the provisionOutcome property value. The provisionOutcome property
     * @param RegisterProvisionPostRequestBody_provisionOutcome|null $value Value to set for the provisionOutcome property.
    */
    public function setProvisionOutcome(?RegisterProvisionPostRequestBody_provisionOutcome $value): void {
        $this->provisionOutcome = $value;
    }

    /**
     * Sets the provisionSource property value. The provisionSource property
     * @param RegisterProvisionPostRequestBody_provisionSource|null $value Value to set for the provisionSource property.
    */
    public function setProvisionSource(?RegisterProvisionPostRequestBody_provisionSource $value): void {
        $this->provisionSource = $value;
    }

    /**
     * Sets the uid property value. The uid property
     * @param string|null $value Value to set for the uid property.
    */
    public function setUid(?string $value): void {
        $this->uid = $value;
    }

}
