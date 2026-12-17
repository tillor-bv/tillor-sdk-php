<?php

namespace Tillor\Generated\Orgs\Item\Vies\Validate;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ValidatePostResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $address The address property
    */
    private ?string $address = null;
    
    /**
     * @var bool|null $isValid The isValid property
    */
    private ?bool $isValid = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $originalVatNumber The originalVatNumber property
    */
    private ?string $originalVatNumber = null;
    
    /**
     * @var ValidatePostResponse_parsedAddress|null $parsedAddress The parsedAddress property
    */
    private ?ValidatePostResponse_parsedAddress $parsedAddress = null;
    
    /**
     * @var string|null $requestDate The requestDate property
    */
    private ?string $requestDate = null;
    
    /**
     * @var string|null $requestIdentifier The requestIdentifier property
    */
    private ?string $requestIdentifier = null;
    
    /**
     * @var string|null $userError The userError property
    */
    private ?string $userError = null;
    
    /**
     * @var string|null $vatNumber The vatNumber property
    */
    private ?string $vatNumber = null;
    
    /**
     * @var ValidatePostResponse_viesApproximate|null $viesApproximate The viesApproximate property
    */
    private ?ValidatePostResponse_viesApproximate $viesApproximate = null;
    
    /**
     * Instantiates a new ValidatePostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ValidatePostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ValidatePostResponse {
        return new ValidatePostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The address property
     * @return string|null
    */
    public function getAddress(): ?string {
        return $this->address;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getStringValue()),
            'isValid' => fn(ParseNode $n) => $o->setIsValid($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'originalVatNumber' => fn(ParseNode $n) => $o->setOriginalVatNumber($n->getStringValue()),
            'parsedAddress' => fn(ParseNode $n) => $o->setParsedAddress($n->getObjectValue([ValidatePostResponse_parsedAddress::class, 'createFromDiscriminatorValue'])),
            'requestDate' => fn(ParseNode $n) => $o->setRequestDate($n->getStringValue()),
            'requestIdentifier' => fn(ParseNode $n) => $o->setRequestIdentifier($n->getStringValue()),
            'userError' => fn(ParseNode $n) => $o->setUserError($n->getStringValue()),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getStringValue()),
            'viesApproximate' => fn(ParseNode $n) => $o->setViesApproximate($n->getObjectValue([ValidatePostResponse_viesApproximate::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the isValid property value. The isValid property
     * @return bool|null
    */
    public function getIsValid(): ?bool {
        return $this->isValid;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the originalVatNumber property value. The originalVatNumber property
     * @return string|null
    */
    public function getOriginalVatNumber(): ?string {
        return $this->originalVatNumber;
    }

    /**
     * Gets the parsedAddress property value. The parsedAddress property
     * @return ValidatePostResponse_parsedAddress|null
    */
    public function getParsedAddress(): ?ValidatePostResponse_parsedAddress {
        return $this->parsedAddress;
    }

    /**
     * Gets the requestDate property value. The requestDate property
     * @return string|null
    */
    public function getRequestDate(): ?string {
        return $this->requestDate;
    }

    /**
     * Gets the requestIdentifier property value. The requestIdentifier property
     * @return string|null
    */
    public function getRequestIdentifier(): ?string {
        return $this->requestIdentifier;
    }

    /**
     * Gets the userError property value. The userError property
     * @return string|null
    */
    public function getUserError(): ?string {
        return $this->userError;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return string|null
    */
    public function getVatNumber(): ?string {
        return $this->vatNumber;
    }

    /**
     * Gets the viesApproximate property value. The viesApproximate property
     * @return ValidatePostResponse_viesApproximate|null
    */
    public function getViesApproximate(): ?ValidatePostResponse_viesApproximate {
        return $this->viesApproximate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('address', $this->getAddress());
        $writer->writeBooleanValue('isValid', $this->getIsValid());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('originalVatNumber', $this->getOriginalVatNumber());
        $writer->writeObjectValue('parsedAddress', $this->getParsedAddress());
        $writer->writeStringValue('requestDate', $this->getRequestDate());
        $writer->writeStringValue('requestIdentifier', $this->getRequestIdentifier());
        $writer->writeStringValue('userError', $this->getUserError());
        $writer->writeStringValue('vatNumber', $this->getVatNumber());
        $writer->writeObjectValue('viesApproximate', $this->getViesApproximate());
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
     * Sets the address property value. The address property
     * @param string|null $value Value to set for the address property.
    */
    public function setAddress(?string $value): void {
        $this->address = $value;
    }

    /**
     * Sets the isValid property value. The isValid property
     * @param bool|null $value Value to set for the isValid property.
    */
    public function setIsValid(?bool $value): void {
        $this->isValid = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the originalVatNumber property value. The originalVatNumber property
     * @param string|null $value Value to set for the originalVatNumber property.
    */
    public function setOriginalVatNumber(?string $value): void {
        $this->originalVatNumber = $value;
    }

    /**
     * Sets the parsedAddress property value. The parsedAddress property
     * @param ValidatePostResponse_parsedAddress|null $value Value to set for the parsedAddress property.
    */
    public function setParsedAddress(?ValidatePostResponse_parsedAddress $value): void {
        $this->parsedAddress = $value;
    }

    /**
     * Sets the requestDate property value. The requestDate property
     * @param string|null $value Value to set for the requestDate property.
    */
    public function setRequestDate(?string $value): void {
        $this->requestDate = $value;
    }

    /**
     * Sets the requestIdentifier property value. The requestIdentifier property
     * @param string|null $value Value to set for the requestIdentifier property.
    */
    public function setRequestIdentifier(?string $value): void {
        $this->requestIdentifier = $value;
    }

    /**
     * Sets the userError property value. The userError property
     * @param string|null $value Value to set for the userError property.
    */
    public function setUserError(?string $value): void {
        $this->userError = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param string|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?string $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the viesApproximate property value. The viesApproximate property
     * @param ValidatePostResponse_viesApproximate|null $value Value to set for the viesApproximate property.
    */
    public function setViesApproximate(?ValidatePostResponse_viesApproximate $value): void {
        $this->viesApproximate = $value;
    }

}
