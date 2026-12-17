<?php

namespace Tillor\Generated\Orgs\Item\MandateAgreements\Item\Device;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DeviceGetResponse_agreement implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $debtorName The debtorName property
    */
    private ?string $debtorName = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var string|null $mandateId The mandateId property
    */
    private ?string $mandateId = null;
    
    /**
     * @var string|null $reference The reference property
    */
    private ?string $reference = null;
    
    /**
     * @var DeviceGetResponse_agreement_selectedMethod|null $selectedMethod The selectedMethod property
    */
    private ?DeviceGetResponse_agreement_selectedMethod $selectedMethod = null;
    
    /**
     * @var DateTime|null $signedAt The signedAt property
    */
    private ?DateTime $signedAt = null;
    
    /**
     * @var DeviceGetResponse_agreement_status|null $status The status property
    */
    private ?DeviceGetResponse_agreement_status $status = null;
    
    /**
     * Instantiates a new DeviceGetResponse_agreement and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DeviceGetResponse_agreement
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DeviceGetResponse_agreement {
        return new DeviceGetResponse_agreement();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the debtorName property value. The debtorName property
     * @return string|null
    */
    public function getDebtorName(): ?string {
        return $this->debtorName;
    }

    /**
     * Gets the expiresAt property value. The expiresAt property
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'debtorName' => fn(ParseNode $n) => $o->setDebtorName($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'mandateId' => fn(ParseNode $n) => $o->setMandateId($n->getStringValue()),
            'reference' => fn(ParseNode $n) => $o->setReference($n->getStringValue()),
            'selectedMethod' => fn(ParseNode $n) => $o->setSelectedMethod($n->getEnumValue(DeviceGetResponse_agreement_selectedMethod::class)),
            'signedAt' => fn(ParseNode $n) => $o->setSignedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(DeviceGetResponse_agreement_status::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the mandateId property value. The mandateId property
     * @return string|null
    */
    public function getMandateId(): ?string {
        return $this->mandateId;
    }

    /**
     * Gets the reference property value. The reference property
     * @return string|null
    */
    public function getReference(): ?string {
        return $this->reference;
    }

    /**
     * Gets the selectedMethod property value. The selectedMethod property
     * @return DeviceGetResponse_agreement_selectedMethod|null
    */
    public function getSelectedMethod(): ?DeviceGetResponse_agreement_selectedMethod {
        return $this->selectedMethod;
    }

    /**
     * Gets the signedAt property value. The signedAt property
     * @return DateTime|null
    */
    public function getSignedAt(): ?DateTime {
        return $this->signedAt;
    }

    /**
     * Gets the status property value. The status property
     * @return DeviceGetResponse_agreement_status|null
    */
    public function getStatus(): ?DeviceGetResponse_agreement_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('debtorName', $this->getDebtorName());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeStringValue('mandateId', $this->getMandateId());
        $writer->writeStringValue('reference', $this->getReference());
        $writer->writeEnumValue('selectedMethod', $this->getSelectedMethod());
        $writer->writeDateTimeValue('signedAt', $this->getSignedAt());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the debtorName property value. The debtorName property
     * @param string|null $value Value to set for the debtorName property.
    */
    public function setDebtorName(?string $value): void {
        $this->debtorName = $value;
    }

    /**
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the mandateId property value. The mandateId property
     * @param string|null $value Value to set for the mandateId property.
    */
    public function setMandateId(?string $value): void {
        $this->mandateId = $value;
    }

    /**
     * Sets the reference property value. The reference property
     * @param string|null $value Value to set for the reference property.
    */
    public function setReference(?string $value): void {
        $this->reference = $value;
    }

    /**
     * Sets the selectedMethod property value. The selectedMethod property
     * @param DeviceGetResponse_agreement_selectedMethod|null $value Value to set for the selectedMethod property.
    */
    public function setSelectedMethod(?DeviceGetResponse_agreement_selectedMethod $value): void {
        $this->selectedMethod = $value;
    }

    /**
     * Sets the signedAt property value. The signedAt property
     * @param DateTime|null $value Value to set for the signedAt property.
    */
    public function setSignedAt(?DateTime $value): void {
        $this->signedAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param DeviceGetResponse_agreement_status|null $value Value to set for the status property.
    */
    public function setStatus(?DeviceGetResponse_agreement_status $value): void {
        $this->status = $value;
    }

}
