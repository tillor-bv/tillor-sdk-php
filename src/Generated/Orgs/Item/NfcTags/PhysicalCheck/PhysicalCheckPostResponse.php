<?php

namespace Tillor\Generated\Orgs\Item\NfcTags\PhysicalCheck;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhysicalCheckPostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $balance The balance property
    */
    private ?float $balance = null;
    
    /**
     * @var string|null $personalUrl The personalUrl property
    */
    private ?string $personalUrl = null;
    
    /**
     * @var float|null $physicalBalance The physicalBalance property
    */
    private ?float $physicalBalance = null;
    
    /**
     * @var DateTime|null $physicalCheckedAt The physicalCheckedAt property
    */
    private ?DateTime $physicalCheckedAt = null;
    
    /**
     * Instantiates a new PhysicalCheckPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhysicalCheckPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhysicalCheckPostResponse {
        return new PhysicalCheckPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the balance property value. The balance property
     * @return float|null
    */
    public function getBalance(): ?float {
        return $this->balance;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'balance' => fn(ParseNode $n) => $o->setBalance($n->getFloatValue()),
            'personalUrl' => fn(ParseNode $n) => $o->setPersonalUrl($n->getStringValue()),
            'physicalBalance' => fn(ParseNode $n) => $o->setPhysicalBalance($n->getFloatValue()),
            'physicalCheckedAt' => fn(ParseNode $n) => $o->setPhysicalCheckedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the personalUrl property value. The personalUrl property
     * @return string|null
    */
    public function getPersonalUrl(): ?string {
        return $this->personalUrl;
    }

    /**
     * Gets the physicalBalance property value. The physicalBalance property
     * @return float|null
    */
    public function getPhysicalBalance(): ?float {
        return $this->physicalBalance;
    }

    /**
     * Gets the physicalCheckedAt property value. The physicalCheckedAt property
     * @return DateTime|null
    */
    public function getPhysicalCheckedAt(): ?DateTime {
        return $this->physicalCheckedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('balance', $this->getBalance());
        $writer->writeStringValue('personalUrl', $this->getPersonalUrl());
        $writer->writeFloatValue('physicalBalance', $this->getPhysicalBalance());
        $writer->writeDateTimeValue('physicalCheckedAt', $this->getPhysicalCheckedAt());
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
     * Sets the balance property value. The balance property
     * @param float|null $value Value to set for the balance property.
    */
    public function setBalance(?float $value): void {
        $this->balance = $value;
    }

    /**
     * Sets the personalUrl property value. The personalUrl property
     * @param string|null $value Value to set for the personalUrl property.
    */
    public function setPersonalUrl(?string $value): void {
        $this->personalUrl = $value;
    }

    /**
     * Sets the physicalBalance property value. The physicalBalance property
     * @param float|null $value Value to set for the physicalBalance property.
    */
    public function setPhysicalBalance(?float $value): void {
        $this->physicalBalance = $value;
    }

    /**
     * Sets the physicalCheckedAt property value. The physicalCheckedAt property
     * @param DateTime|null $value Value to set for the physicalCheckedAt property.
    */
    public function setPhysicalCheckedAt(?DateTime $value): void {
        $this->physicalCheckedAt = $value;
    }

}
