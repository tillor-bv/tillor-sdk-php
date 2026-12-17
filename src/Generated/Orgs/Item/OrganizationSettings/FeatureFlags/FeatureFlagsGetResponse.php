<?php

namespace Tillor\Generated\Orgs\Item\OrganizationSettings\FeatureFlags;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FeatureFlagsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $lprAccessMethods The lprAccessMethods property
    */
    private ?bool $lprAccessMethods = null;
    
    /**
     * @var bool|null $nfcAccessMethods The nfcAccessMethods property
    */
    private ?bool $nfcAccessMethods = null;
    
    /**
     * @var bool|null $pinCodeAccessMethods The pinCodeAccessMethods property
    */
    private ?bool $pinCodeAccessMethods = null;
    
    /**
     * @var bool|null $qrCodeAccessMethods The qrCodeAccessMethods property
    */
    private ?bool $qrCodeAccessMethods = null;
    
    /**
     * @var bool|null $sendRealEmailsOutsideProduction The sendRealEmailsOutsideProduction property
    */
    private ?bool $sendRealEmailsOutsideProduction = null;
    
    /**
     * Instantiates a new FeatureFlagsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setLprAccessMethods(false);
        $this->setNfcAccessMethods(false);
        $this->setPinCodeAccessMethods(false);
        $this->setQrCodeAccessMethods(false);
        $this->setSendRealEmailsOutsideProduction(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FeatureFlagsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FeatureFlagsGetResponse {
        return new FeatureFlagsGetResponse();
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
            'lprAccessMethods' => fn(ParseNode $n) => $o->setLprAccessMethods($n->getBooleanValue()),
            'nfcAccessMethods' => fn(ParseNode $n) => $o->setNfcAccessMethods($n->getBooleanValue()),
            'pinCodeAccessMethods' => fn(ParseNode $n) => $o->setPinCodeAccessMethods($n->getBooleanValue()),
            'qrCodeAccessMethods' => fn(ParseNode $n) => $o->setQrCodeAccessMethods($n->getBooleanValue()),
            'sendRealEmailsOutsideProduction' => fn(ParseNode $n) => $o->setSendRealEmailsOutsideProduction($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the lprAccessMethods property value. The lprAccessMethods property
     * @return bool|null
    */
    public function getLprAccessMethods(): ?bool {
        return $this->lprAccessMethods;
    }

    /**
     * Gets the nfcAccessMethods property value. The nfcAccessMethods property
     * @return bool|null
    */
    public function getNfcAccessMethods(): ?bool {
        return $this->nfcAccessMethods;
    }

    /**
     * Gets the pinCodeAccessMethods property value. The pinCodeAccessMethods property
     * @return bool|null
    */
    public function getPinCodeAccessMethods(): ?bool {
        return $this->pinCodeAccessMethods;
    }

    /**
     * Gets the qrCodeAccessMethods property value. The qrCodeAccessMethods property
     * @return bool|null
    */
    public function getQrCodeAccessMethods(): ?bool {
        return $this->qrCodeAccessMethods;
    }

    /**
     * Gets the sendRealEmailsOutsideProduction property value. The sendRealEmailsOutsideProduction property
     * @return bool|null
    */
    public function getSendRealEmailsOutsideProduction(): ?bool {
        return $this->sendRealEmailsOutsideProduction;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('lprAccessMethods', $this->getLprAccessMethods());
        $writer->writeBooleanValue('nfcAccessMethods', $this->getNfcAccessMethods());
        $writer->writeBooleanValue('pinCodeAccessMethods', $this->getPinCodeAccessMethods());
        $writer->writeBooleanValue('qrCodeAccessMethods', $this->getQrCodeAccessMethods());
        $writer->writeBooleanValue('sendRealEmailsOutsideProduction', $this->getSendRealEmailsOutsideProduction());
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
     * Sets the lprAccessMethods property value. The lprAccessMethods property
     * @param bool|null $value Value to set for the lprAccessMethods property.
    */
    public function setLprAccessMethods(?bool $value): void {
        $this->lprAccessMethods = $value;
    }

    /**
     * Sets the nfcAccessMethods property value. The nfcAccessMethods property
     * @param bool|null $value Value to set for the nfcAccessMethods property.
    */
    public function setNfcAccessMethods(?bool $value): void {
        $this->nfcAccessMethods = $value;
    }

    /**
     * Sets the pinCodeAccessMethods property value. The pinCodeAccessMethods property
     * @param bool|null $value Value to set for the pinCodeAccessMethods property.
    */
    public function setPinCodeAccessMethods(?bool $value): void {
        $this->pinCodeAccessMethods = $value;
    }

    /**
     * Sets the qrCodeAccessMethods property value. The qrCodeAccessMethods property
     * @param bool|null $value Value to set for the qrCodeAccessMethods property.
    */
    public function setQrCodeAccessMethods(?bool $value): void {
        $this->qrCodeAccessMethods = $value;
    }

    /**
     * Sets the sendRealEmailsOutsideProduction property value. The sendRealEmailsOutsideProduction property
     * @param bool|null $value Value to set for the sendRealEmailsOutsideProduction property.
    */
    public function setSendRealEmailsOutsideProduction(?bool $value): void {
        $this->sendRealEmailsOutsideProduction = $value;
    }

}
