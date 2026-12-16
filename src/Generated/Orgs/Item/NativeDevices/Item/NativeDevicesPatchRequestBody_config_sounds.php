<?php

namespace Tillor\Generated\Orgs\Item\NativeDevices\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NativeDevicesPatchRequestBody_config_sounds implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_batteryLow|null $batteryLow The batteryLow property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_batteryLow $batteryLow = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_birthday|null $birthday The birthday property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_birthday $birthday = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_invoicePaid|null $invoicePaid The invoicePaid property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_invoicePaid $invoicePaid = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_nfcFail|null $nfcFail The nfcFail property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_nfcFail $nfcFail = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_nfcSuccess|null $nfcSuccess The nfcSuccess property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_nfcSuccess $nfcSuccess = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_pdfReceived|null $pdfReceived The pdfReceived property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_pdfReceived $pdfReceived = null;
    
    /**
     * @var NativeDevicesPatchRequestBody_config_sounds_updateComplete|null $updateComplete The updateComplete property
    */
    private ?NativeDevicesPatchRequestBody_config_sounds_updateComplete $updateComplete = null;
    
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
     * @return NativeDevicesPatchRequestBody_config_sounds_batteryLow|null
    */
    public function getBatteryLow(): ?NativeDevicesPatchRequestBody_config_sounds_batteryLow {
        return $this->batteryLow;
    }

    /**
     * Gets the birthday property value. The birthday property
     * @return NativeDevicesPatchRequestBody_config_sounds_birthday|null
    */
    public function getBirthday(): ?NativeDevicesPatchRequestBody_config_sounds_birthday {
        return $this->birthday;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'batteryLow' => fn(ParseNode $n) => $o->setBatteryLow($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds_batteryLow::class, 'createFromDiscriminatorValue'])),
            'birthday' => fn(ParseNode $n) => $o->setBirthday($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds_birthday::class, 'createFromDiscriminatorValue'])),
            'invoicePaid' => fn(ParseNode $n) => $o->setInvoicePaid($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds_invoicePaid::class, 'createFromDiscriminatorValue'])),
            'nfcFail' => fn(ParseNode $n) => $o->setNfcFail($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds_nfcFail::class, 'createFromDiscriminatorValue'])),
            'nfcSuccess' => fn(ParseNode $n) => $o->setNfcSuccess($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds_nfcSuccess::class, 'createFromDiscriminatorValue'])),
            'pdfReceived' => fn(ParseNode $n) => $o->setPdfReceived($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds_pdfReceived::class, 'createFromDiscriminatorValue'])),
            'updateComplete' => fn(ParseNode $n) => $o->setUpdateComplete($n->getObjectValue([NativeDevicesPatchRequestBody_config_sounds_updateComplete::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoicePaid property value. The invoicePaid property
     * @return NativeDevicesPatchRequestBody_config_sounds_invoicePaid|null
    */
    public function getInvoicePaid(): ?NativeDevicesPatchRequestBody_config_sounds_invoicePaid {
        return $this->invoicePaid;
    }

    /**
     * Gets the nfcFail property value. The nfcFail property
     * @return NativeDevicesPatchRequestBody_config_sounds_nfcFail|null
    */
    public function getNfcFail(): ?NativeDevicesPatchRequestBody_config_sounds_nfcFail {
        return $this->nfcFail;
    }

    /**
     * Gets the nfcSuccess property value. The nfcSuccess property
     * @return NativeDevicesPatchRequestBody_config_sounds_nfcSuccess|null
    */
    public function getNfcSuccess(): ?NativeDevicesPatchRequestBody_config_sounds_nfcSuccess {
        return $this->nfcSuccess;
    }

    /**
     * Gets the pdfReceived property value. The pdfReceived property
     * @return NativeDevicesPatchRequestBody_config_sounds_pdfReceived|null
    */
    public function getPdfReceived(): ?NativeDevicesPatchRequestBody_config_sounds_pdfReceived {
        return $this->pdfReceived;
    }

    /**
     * Gets the updateComplete property value. The updateComplete property
     * @return NativeDevicesPatchRequestBody_config_sounds_updateComplete|null
    */
    public function getUpdateComplete(): ?NativeDevicesPatchRequestBody_config_sounds_updateComplete {
        return $this->updateComplete;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('batteryLow', $this->getBatteryLow());
        $writer->writeObjectValue('birthday', $this->getBirthday());
        $writer->writeObjectValue('invoicePaid', $this->getInvoicePaid());
        $writer->writeObjectValue('nfcFail', $this->getNfcFail());
        $writer->writeObjectValue('nfcSuccess', $this->getNfcSuccess());
        $writer->writeObjectValue('pdfReceived', $this->getPdfReceived());
        $writer->writeObjectValue('updateComplete', $this->getUpdateComplete());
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
     * @param NativeDevicesPatchRequestBody_config_sounds_batteryLow|null $value Value to set for the batteryLow property.
    */
    public function setBatteryLow(?NativeDevicesPatchRequestBody_config_sounds_batteryLow $value): void {
        $this->batteryLow = $value;
    }

    /**
     * Sets the birthday property value. The birthday property
     * @param NativeDevicesPatchRequestBody_config_sounds_birthday|null $value Value to set for the birthday property.
    */
    public function setBirthday(?NativeDevicesPatchRequestBody_config_sounds_birthday $value): void {
        $this->birthday = $value;
    }

    /**
     * Sets the invoicePaid property value. The invoicePaid property
     * @param NativeDevicesPatchRequestBody_config_sounds_invoicePaid|null $value Value to set for the invoicePaid property.
    */
    public function setInvoicePaid(?NativeDevicesPatchRequestBody_config_sounds_invoicePaid $value): void {
        $this->invoicePaid = $value;
    }

    /**
     * Sets the nfcFail property value. The nfcFail property
     * @param NativeDevicesPatchRequestBody_config_sounds_nfcFail|null $value Value to set for the nfcFail property.
    */
    public function setNfcFail(?NativeDevicesPatchRequestBody_config_sounds_nfcFail $value): void {
        $this->nfcFail = $value;
    }

    /**
     * Sets the nfcSuccess property value. The nfcSuccess property
     * @param NativeDevicesPatchRequestBody_config_sounds_nfcSuccess|null $value Value to set for the nfcSuccess property.
    */
    public function setNfcSuccess(?NativeDevicesPatchRequestBody_config_sounds_nfcSuccess $value): void {
        $this->nfcSuccess = $value;
    }

    /**
     * Sets the pdfReceived property value. The pdfReceived property
     * @param NativeDevicesPatchRequestBody_config_sounds_pdfReceived|null $value Value to set for the pdfReceived property.
    */
    public function setPdfReceived(?NativeDevicesPatchRequestBody_config_sounds_pdfReceived $value): void {
        $this->pdfReceived = $value;
    }

    /**
     * Sets the updateComplete property value. The updateComplete property
     * @param NativeDevicesPatchRequestBody_config_sounds_updateComplete|null $value Value to set for the updateComplete property.
    */
    public function setUpdateComplete(?NativeDevicesPatchRequestBody_config_sounds_updateComplete $value): void {
        $this->updateComplete = $value;
    }

}
