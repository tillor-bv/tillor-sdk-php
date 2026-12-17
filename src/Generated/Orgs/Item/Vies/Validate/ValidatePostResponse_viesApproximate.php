<?php

namespace Tillor\Generated\Orgs\Item\Vies\Validate;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ValidatePostResponse_viesApproximate implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var string|null $companyType The companyType property
    */
    private ?string $companyType = null;
    
    /**
     * @var float|null $matchCity The matchCity property
    */
    private ?float $matchCity = null;
    
    /**
     * @var float|null $matchCompanyType The matchCompanyType property
    */
    private ?float $matchCompanyType = null;
    
    /**
     * @var float|null $matchName The matchName property
    */
    private ?float $matchName = null;
    
    /**
     * @var float|null $matchPostalCode The matchPostalCode property
    */
    private ?float $matchPostalCode = null;
    
    /**
     * @var float|null $matchStreet The matchStreet property
    */
    private ?float $matchStreet = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $postalCode The postalCode property
    */
    private ?string $postalCode = null;
    
    /**
     * @var string|null $street The street property
    */
    private ?string $street = null;
    
    /**
     * Instantiates a new ValidatePostResponse_viesApproximate and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ValidatePostResponse_viesApproximate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ValidatePostResponse_viesApproximate {
        return new ValidatePostResponse_viesApproximate();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the companyType property value. The companyType property
     * @return string|null
    */
    public function getCompanyType(): ?string {
        return $this->companyType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'companyType' => fn(ParseNode $n) => $o->setCompanyType($n->getStringValue()),
            'matchCity' => fn(ParseNode $n) => $o->setMatchCity($n->getFloatValue()),
            'matchCompanyType' => fn(ParseNode $n) => $o->setMatchCompanyType($n->getFloatValue()),
            'matchName' => fn(ParseNode $n) => $o->setMatchName($n->getFloatValue()),
            'matchPostalCode' => fn(ParseNode $n) => $o->setMatchPostalCode($n->getFloatValue()),
            'matchStreet' => fn(ParseNode $n) => $o->setMatchStreet($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'postalCode' => fn(ParseNode $n) => $o->setPostalCode($n->getStringValue()),
            'street' => fn(ParseNode $n) => $o->setStreet($n->getStringValue()),
        ];
    }

    /**
     * Gets the matchCity property value. The matchCity property
     * @return float|null
    */
    public function getMatchCity(): ?float {
        return $this->matchCity;
    }

    /**
     * Gets the matchCompanyType property value. The matchCompanyType property
     * @return float|null
    */
    public function getMatchCompanyType(): ?float {
        return $this->matchCompanyType;
    }

    /**
     * Gets the matchName property value. The matchName property
     * @return float|null
    */
    public function getMatchName(): ?float {
        return $this->matchName;
    }

    /**
     * Gets the matchPostalCode property value. The matchPostalCode property
     * @return float|null
    */
    public function getMatchPostalCode(): ?float {
        return $this->matchPostalCode;
    }

    /**
     * Gets the matchStreet property value. The matchStreet property
     * @return float|null
    */
    public function getMatchStreet(): ?float {
        return $this->matchStreet;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the postalCode property value. The postalCode property
     * @return string|null
    */
    public function getPostalCode(): ?string {
        return $this->postalCode;
    }

    /**
     * Gets the street property value. The street property
     * @return string|null
    */
    public function getStreet(): ?string {
        return $this->street;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('companyType', $this->getCompanyType());
        $writer->writeFloatValue('matchCity', $this->getMatchCity());
        $writer->writeFloatValue('matchCompanyType', $this->getMatchCompanyType());
        $writer->writeFloatValue('matchName', $this->getMatchName());
        $writer->writeFloatValue('matchPostalCode', $this->getMatchPostalCode());
        $writer->writeFloatValue('matchStreet', $this->getMatchStreet());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('postalCode', $this->getPostalCode());
        $writer->writeStringValue('street', $this->getStreet());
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
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the companyType property value. The companyType property
     * @param string|null $value Value to set for the companyType property.
    */
    public function setCompanyType(?string $value): void {
        $this->companyType = $value;
    }

    /**
     * Sets the matchCity property value. The matchCity property
     * @param float|null $value Value to set for the matchCity property.
    */
    public function setMatchCity(?float $value): void {
        $this->matchCity = $value;
    }

    /**
     * Sets the matchCompanyType property value. The matchCompanyType property
     * @param float|null $value Value to set for the matchCompanyType property.
    */
    public function setMatchCompanyType(?float $value): void {
        $this->matchCompanyType = $value;
    }

    /**
     * Sets the matchName property value. The matchName property
     * @param float|null $value Value to set for the matchName property.
    */
    public function setMatchName(?float $value): void {
        $this->matchName = $value;
    }

    /**
     * Sets the matchPostalCode property value. The matchPostalCode property
     * @param float|null $value Value to set for the matchPostalCode property.
    */
    public function setMatchPostalCode(?float $value): void {
        $this->matchPostalCode = $value;
    }

    /**
     * Sets the matchStreet property value. The matchStreet property
     * @param float|null $value Value to set for the matchStreet property.
    */
    public function setMatchStreet(?float $value): void {
        $this->matchStreet = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the postalCode property value. The postalCode property
     * @param string|null $value Value to set for the postalCode property.
    */
    public function setPostalCode(?string $value): void {
        $this->postalCode = $value;
    }

    /**
     * Sets the street property value. The street property
     * @param string|null $value Value to set for the street property.
    */
    public function setStreet(?string $value): void {
        $this->street = $value;
    }

}
