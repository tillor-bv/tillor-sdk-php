<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_sounds implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $batteryLow The batteryLow property
    */
    private ?string $batteryLow = null;
    
    /**
     * @var string|null $birthday The birthday property
    */
    private ?string $birthday = null;
    
    /**
     * @var string|null $invoicePaid The invoicePaid property
    */
    private ?string $invoicePaid = null;
    
    /**
     * @var string|null $nfcFail The nfcFail property
    */
    private ?string $nfcFail = null;
    
    /**
     * @var string|null $nfcSuccess The nfcSuccess property
    */
    private ?string $nfcSuccess = null;
    
    /**
     * @var string|null $pdfReceived The pdfReceived property
    */
    private ?string $pdfReceived = null;
    
    /**
     * @var string|null $updateComplete The updateComplete property
    */
    private ?string $updateComplete = null;
    
    /**
     * Instantiates a new NativeDevicesPatchRequestBody_config_sounds and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NativeDevicesPatchRequestBody_config_sounds
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NativeDevicesPatchRequestBody_config_sounds {
        return new NativeDevicesPatchRequestBody_config_sounds();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the batteryLow property value. The batteryLow property
     * @return string|null
    */
    public function getBatteryLow(): ?string {
        return $this->batteryLow;
    }

    /**
     * Gets the birthday property value. The birthday property
     * @return string|null
    */
    public function getBirthday(): ?string {
        return $this->birthday;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'batteryLow' => fn(ParseNode $n) => $o->setBatteryLow($n->getStringValue()),
            'birthday' => fn(ParseNode $n) => $o->setBirthday($n->getStringValue()),
            'invoicePaid' => fn(ParseNode $n) => $o->setInvoicePaid($n->getStringValue()),
            'nfcFail' => fn(ParseNode $n) => $o->setNfcFail($n->getStringValue()),
            'nfcSuccess' => fn(ParseNode $n) => $o->setNfcSuccess($n->getStringValue()),
            'pdfReceived' => fn(ParseNode $n) => $o->setPdfReceived($n->getStringValue()),
            'updateComplete' => fn(ParseNode $n) => $o->setUpdateComplete($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoicePaid property value. The invoicePaid property
     * @return string|null
    */
    public function getInvoicePaid(): ?string {
        return $this->invoicePaid;
    }

    /**
     * Gets the nfcFail property value. The nfcFail property
     * @return string|null
    */
    public function getNfcFail(): ?string {
        return $this->nfcFail;
    }

    /**
     * Gets the nfcSuccess property value. The nfcSuccess property
     * @return string|null
    */
    public function getNfcSuccess(): ?string {
        return $this->nfcSuccess;
    }

    /**
     * Gets the pdfReceived property value. The pdfReceived property
     * @return string|null
    */
    public function getPdfReceived(): ?string {
        return $this->pdfReceived;
    }

    /**
     * Gets the updateComplete property value. The updateComplete property
     * @return string|null
    */
    public function getUpdateComplete(): ?string {
        return $this->updateComplete;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('batteryLow', $this->getBatteryLow());
        $writer->writeStringValue('birthday', $this->getBirthday());
        $writer->writeStringValue('invoicePaid', $this->getInvoicePaid());
        $writer->writeStringValue('nfcFail', $this->getNfcFail());
        $writer->writeStringValue('nfcSuccess', $this->getNfcSuccess());
        $writer->writeStringValue('pdfReceived', $this->getPdfReceived());
        $writer->writeStringValue('updateComplete', $this->getUpdateComplete());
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
     * Sets the batteryLow property value. The batteryLow property
     * @param string|null $value Value to set for the batteryLow property.
    */
    public function setBatteryLow(?string $value): void {
        $this->batteryLow = $value;
    }

    /**
     * Sets the birthday property value. The birthday property
     * @param string|null $value Value to set for the birthday property.
    */
    public function setBirthday(?string $value): void {
        $this->birthday = $value;
    }

    /**
     * Sets the invoicePaid property value. The invoicePaid property
     * @param string|null $value Value to set for the invoicePaid property.
    */
    public function setInvoicePaid(?string $value): void {
        $this->invoicePaid = $value;
    }

    /**
     * Sets the nfcFail property value. The nfcFail property
     * @param string|null $value Value to set for the nfcFail property.
    */
    public function setNfcFail(?string $value): void {
        $this->nfcFail = $value;
    }

    /**
     * Sets the nfcSuccess property value. The nfcSuccess property
     * @param string|null $value Value to set for the nfcSuccess property.
    */
    public function setNfcSuccess(?string $value): void {
        $this->nfcSuccess = $value;
    }

    /**
     * Sets the pdfReceived property value. The pdfReceived property
     * @param string|null $value Value to set for the pdfReceived property.
    */
    public function setPdfReceived(?string $value): void {
        $this->pdfReceived = $value;
    }

    /**
     * Sets the updateComplete property value. The updateComplete property
     * @param string|null $value Value to set for the updateComplete property.
    */
    public function setUpdateComplete(?string $value): void {
        $this->updateComplete = $value;
    }

}
