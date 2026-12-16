<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\PhysicalCheck;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhysicalCheckPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $checkId The checkId property
    */
    private ?string $checkId = null;
    
    /**
     * @var string|null $installationId The installationId property
    */
    private ?string $installationId = null;
    
    /**
     * @var PhysicalCheckPostRequestBody_ndefUrl|null $ndefUrl The ndefUrl property
    */
    private ?PhysicalCheckPostRequestBody_ndefUrl $ndefUrl = null;
    
    /**
     * @var DateTime|null $occurredAt The occurredAt property
    */
    private ?DateTime $occurredAt = null;
    
    /**
     * @var PhysicalCheckPostRequestBody_outcome|null $outcome The outcome property
    */
    private ?PhysicalCheckPostRequestBody_outcome $outcome = null;
    
    /**
     * @var float|null $physicalBalance The physicalBalance property
    */
    private ?float $physicalBalance = null;
    
    /**
     * @var float|null $physicalBalanceBefore The physicalBalanceBefore property
    */
    private ?float $physicalBalanceBefore = null;
    
    /**
     * @var string|null $tag The tag property
    */
    private ?string $tag = null;
    
    /**
     * Instantiates a new PhysicalCheckPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhysicalCheckPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhysicalCheckPostRequestBody {
        return new PhysicalCheckPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkId property value. The checkId property
     * @return string|null
    */
    public function getCheckId(): ?string {
        return $this->checkId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'checkId' => fn(ParseNode $n) => $o->setCheckId($n->getStringValue()),
            'installationId' => fn(ParseNode $n) => $o->setInstallationId($n->getStringValue()),
            'ndefUrl' => fn(ParseNode $n) => $o->setNdefUrl($n->getObjectValue([PhysicalCheckPostRequestBody_ndefUrl::class, 'createFromDiscriminatorValue'])),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getEnumValue(PhysicalCheckPostRequestBody_outcome::class)),
            'physicalBalance' => fn(ParseNode $n) => $o->setPhysicalBalance($n->getFloatValue()),
            'physicalBalanceBefore' => fn(ParseNode $n) => $o->setPhysicalBalanceBefore($n->getFloatValue()),
            'tag' => fn(ParseNode $n) => $o->setTag($n->getStringValue()),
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
     * @return PhysicalCheckPostRequestBody_ndefUrl|null
    */
    public function getNdefUrl(): ?PhysicalCheckPostRequestBody_ndefUrl {
        return $this->ndefUrl;
    }

    /**
     * Gets the occurredAt property value. The occurredAt property
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        return $this->occurredAt;
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return PhysicalCheckPostRequestBody_outcome|null
    */
    public function getOutcome(): ?PhysicalCheckPostRequestBody_outcome {
        return $this->outcome;
    }

    /**
     * Gets the physicalBalance property value. The physicalBalance property
     * @return float|null
    */
    public function getPhysicalBalance(): ?float {
        return $this->physicalBalance;
    }

    /**
     * Gets the physicalBalanceBefore property value. The physicalBalanceBefore property
     * @return float|null
    */
    public function getPhysicalBalanceBefore(): ?float {
        return $this->physicalBalanceBefore;
    }

    /**
     * Gets the tag property value. The tag property
     * @return string|null
    */
    public function getTag(): ?string {
        return $this->tag;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('checkId', $this->getCheckId());
        $writer->writeStringValue('installationId', $this->getInstallationId());
        $writer->writeObjectValue('ndefUrl', $this->getNdefUrl());
        $writer->writeDateTimeValue('occurredAt', $this->getOccurredAt());
        $writer->writeEnumValue('outcome', $this->getOutcome());
        $writer->writeFloatValue('physicalBalance', $this->getPhysicalBalance());
        $writer->writeFloatValue('physicalBalanceBefore', $this->getPhysicalBalanceBefore());
        $writer->writeStringValue('tag', $this->getTag());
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
     * Sets the checkId property value. The checkId property
     * @param string|null $value Value to set for the checkId property.
    */
    public function setCheckId(?string $value): void {
        $this->checkId = $value;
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
     * @param PhysicalCheckPostRequestBody_ndefUrl|null $value Value to set for the ndefUrl property.
    */
    public function setNdefUrl(?PhysicalCheckPostRequestBody_ndefUrl $value): void {
        $this->ndefUrl = $value;
    }

    /**
     * Sets the occurredAt property value. The occurredAt property
     * @param DateTime|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param PhysicalCheckPostRequestBody_outcome|null $value Value to set for the outcome property.
    */
    public function setOutcome(?PhysicalCheckPostRequestBody_outcome $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the physicalBalance property value. The physicalBalance property
     * @param float|null $value Value to set for the physicalBalance property.
    */
    public function setPhysicalBalance(?float $value): void {
        $this->physicalBalance = $value;
    }

    /**
     * Sets the physicalBalanceBefore property value. The physicalBalanceBefore property
     * @param float|null $value Value to set for the physicalBalanceBefore property.
    */
    public function setPhysicalBalanceBefore(?float $value): void {
        $this->physicalBalanceBefore = $value;
    }

    /**
     * Sets the tag property value. The tag property
     * @param string|null $value Value to set for the tag property.
    */
    public function setTag(?string $value): void {
        $this->tag = $value;
    }

}
