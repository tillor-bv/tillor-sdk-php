<?php

namespace Tillor\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NotificationDeliveryWithRelationsForCreateExternalNotification_triggeredByUser implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $banExpires The banExpires property
    */
    private ?DateTime $banExpires = null;
    
    /**
     * @var bool|null $banned The banned property
    */
    private ?bool $banned = null;
    
    /**
     * @var string|null $banReason The banReason property
    */
    private ?string $banReason = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $email The email property
    */
    private ?string $email = null;
    
    /**
     * @var bool|null $emailVerified The emailVerified property
    */
    private ?bool $emailVerified = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $image The image property
    */
    private ?string $image = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $role The role property
    */
    private ?string $role = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new NotificationDeliveryWithRelationsForCreateExternalNotification_triggeredByUser and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NotificationDeliveryWithRelationsForCreateExternalNotification_triggeredByUser
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NotificationDeliveryWithRelationsForCreateExternalNotification_triggeredByUser {
        return new NotificationDeliveryWithRelationsForCreateExternalNotification_triggeredByUser();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the banExpires property value. The banExpires property
     * @return DateTime|null
    */
    public function getBanExpires(): ?DateTime {
        return $this->banExpires;
    }

    /**
     * Gets the banned property value. The banned property
     * @return bool|null
    */
    public function getBanned(): ?bool {
        return $this->banned;
    }

    /**
     * Gets the banReason property value. The banReason property
     * @return string|null
    */
    public function getBanReason(): ?string {
        return $this->banReason;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the email property value. The email property
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
    }

    /**
     * Gets the emailVerified property value. The emailVerified property
     * @return bool|null
    */
    public function getEmailVerified(): ?bool {
        return $this->emailVerified;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'banExpires' => fn(ParseNode $n) => $o->setBanExpires($n->getDateTimeValue()),
            'banReason' => fn(ParseNode $n) => $o->setBanReason($n->getStringValue()),
            'banned' => fn(ParseNode $n) => $o->setBanned($n->getBooleanValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'emailVerified' => fn(ParseNode $n) => $o->setEmailVerified($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'image' => fn(ParseNode $n) => $o->setImage($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'role' => fn(ParseNode $n) => $o->setRole($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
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
     * Gets the image property value. The image property
     * @return string|null
    */
    public function getImage(): ?string {
        return $this->image;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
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
     * Gets the role property value. The role property
     * @return string|null
    */
    public function getRole(): ?string {
        return $this->role;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('banExpires', $this->getBanExpires());
        $writer->writeBooleanValue('banned', $this->getBanned());
        $writer->writeStringValue('banReason', $this->getBanReason());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeBooleanValue('emailVerified', $this->getEmailVerified());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('image', $this->getImage());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('role', $this->getRole());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the banExpires property value. The banExpires property
     * @param DateTime|null $value Value to set for the banExpires property.
    */
    public function setBanExpires(?DateTime $value): void {
        $this->banExpires = $value;
    }

    /**
     * Sets the banned property value. The banned property
     * @param bool|null $value Value to set for the banned property.
    */
    public function setBanned(?bool $value): void {
        $this->banned = $value;
    }

    /**
     * Sets the banReason property value. The banReason property
     * @param string|null $value Value to set for the banReason property.
    */
    public function setBanReason(?string $value): void {
        $this->banReason = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the emailVerified property value. The emailVerified property
     * @param bool|null $value Value to set for the emailVerified property.
    */
    public function setEmailVerified(?bool $value): void {
        $this->emailVerified = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the image property value. The image property
     * @param string|null $value Value to set for the image property.
    */
    public function setImage(?string $value): void {
        $this->image = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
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
     * Sets the role property value. The role property
     * @param string|null $value Value to set for the role property.
    */
    public function setRole(?string $value): void {
        $this->role = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Gets the notificationSettings property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getNotificationSettings(): mixed {
        return $this->additionalData['notificationSettings'] ?? null;
    }

    /**
     * Sets the notificationSettings property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the notificationSettings property.
    */
    public function setNotificationSettings(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['notificationSettings'] = $value;
    }

    /**
     * Gets the settings property value: free-form JSON as plain PHP values (arrays, strings, numbers, booleans, null).
     * @return mixed
    */
    public function getSettings(): mixed {
        return $this->additionalData['settings'] ?? null;
    }

    /**
     * Sets the settings property value: any JSON-encodable PHP value.
     * @param mixed $value Value to set for the settings property.
    */
    public function setSettings(mixed $value): void {
        $this->additionalData ??= [];
        $this->additionalData['settings'] = $value;
    }

}
