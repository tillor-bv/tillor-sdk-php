<?php

namespace Tillor\Generated\Landing\Contact;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $captchaToken The captchaToken property
    */
    private ?string $captchaToken = null;
    
    /**
     * @var string|null $email The email property
    */
    private ?string $email = null;
    
    /**
     * @var ContactPostRequestBody_journey|null $journey The journey property
    */
    private ?ContactPostRequestBody_journey $journey = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $pricingQuery The pricingQuery property
    */
    private ?string $pricingQuery = null;
    
    /**
     * @var bool|null $privacyAcknowledged The privacyAcknowledged property
    */
    private ?bool $privacyAcknowledged = null;
    
    /**
     * Instantiates a new ContactPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactPostRequestBody {
        return new ContactPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the captchaToken property value. The captchaToken property
     * @return string|null
    */
    public function getCaptchaToken(): ?string {
        return $this->captchaToken;
    }

    /**
     * Gets the email property value. The email property
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'captchaToken' => fn(ParseNode $n) => $o->setCaptchaToken($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'journey' => fn(ParseNode $n) => $o->setJourney($n->getObjectValue([ContactPostRequestBody_journey::class, 'createFromDiscriminatorValue'])),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'pricingQuery' => fn(ParseNode $n) => $o->setPricingQuery($n->getStringValue()),
            'privacyAcknowledged' => fn(ParseNode $n) => $o->setPrivacyAcknowledged($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the journey property value. The journey property
     * @return ContactPostRequestBody_journey|null
    */
    public function getJourney(): ?ContactPostRequestBody_journey {
        return $this->journey;
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the pricingQuery property value. The pricingQuery property
     * @return string|null
    */
    public function getPricingQuery(): ?string {
        return $this->pricingQuery;
    }

    /**
     * Gets the privacyAcknowledged property value. The privacyAcknowledged property
     * @return bool|null
    */
    public function getPrivacyAcknowledged(): ?bool {
        return $this->privacyAcknowledged;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('captchaToken', $this->getCaptchaToken());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeObjectValue('journey', $this->getJourney());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('pricingQuery', $this->getPricingQuery());
        $writer->writeBooleanValue('privacyAcknowledged', $this->getPrivacyAcknowledged());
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
     * Sets the captchaToken property value. The captchaToken property
     * @param string|null $value Value to set for the captchaToken property.
    */
    public function setCaptchaToken(?string $value): void {
        $this->captchaToken = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the journey property value. The journey property
     * @param ContactPostRequestBody_journey|null $value Value to set for the journey property.
    */
    public function setJourney(?ContactPostRequestBody_journey $value): void {
        $this->journey = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the pricingQuery property value. The pricingQuery property
     * @param string|null $value Value to set for the pricingQuery property.
    */
    public function setPricingQuery(?string $value): void {
        $this->pricingQuery = $value;
    }

    /**
     * Sets the privacyAcknowledged property value. The privacyAcknowledged property
     * @param bool|null $value Value to set for the privacyAcknowledged property.
    */
    public function setPrivacyAcknowledged(?bool $value): void {
        $this->privacyAcknowledged = $value;
    }

}
