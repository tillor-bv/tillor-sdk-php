<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Contacts implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var DateTime|null $birthday The birthday property
    */
    private ?DateTime $birthday = null;
    
    /**
     * @var string|null $birthplace The birthplace property
    */
    private ?string $birthplace = null;
    
    /**
     * @var string|null $comments The comments property
    */
    private ?string $comments = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var Contacts_customer|null $customer The customer property
    */
    private ?Contacts_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $email The email property
    */
    private ?string $email = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isEmergencyContact The isEmergencyContact property
    */
    private ?bool $isEmergencyContact = null;
    
    /**
     * @var string|null $lastName The lastName property
    */
    private ?string $lastName = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var bool|null $mentionOnInvoice The mentionOnInvoice property
    */
    private ?bool $mentionOnInvoice = null;
    
    /**
     * @var string|null $personalNumber The personalNumber property
    */
    private ?string $personalNumber = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var bool|null $portalAccess The portalAccess property
    */
    private ?bool $portalAccess = null;
    
    /**
     * @var string|null $profession The profession property
    */
    private ?string $profession = null;
    
    /**
     * @var Contacts_relation|null $relation The relation property
    */
    private ?Contacts_relation $relation = null;
    
    /**
     * @var string|null $relationOther The relationOther property
    */
    private ?string $relationOther = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new Contacts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Contacts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Contacts {
        return new Contacts();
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
     * Gets the birthday property value. The birthday property
     * @return DateTime|null
    */
    public function getBirthday(): ?DateTime {
        return $this->birthday;
    }

    /**
     * Gets the birthplace property value. The birthplace property
     * @return string|null
    */
    public function getBirthplace(): ?string {
        return $this->birthplace;
    }

    /**
     * Gets the comments property value. The comments property
     * @return string|null
    */
    public function getComments(): ?string {
        return $this->comments;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customer property value. The customer property
     * @return Contacts_customer|null
    */
    public function getCustomer(): ?Contacts_customer {
        return $this->customer;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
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
            'address' => fn(ParseNode $n) => $o->setAddress($n->getStringValue()),
            'birthday' => fn(ParseNode $n) => $o->setBirthday($n->getDateTimeValue()),
            'birthplace' => fn(ParseNode $n) => $o->setBirthplace($n->getStringValue()),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getStringValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([Contacts_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isEmergencyContact' => fn(ParseNode $n) => $o->setIsEmergencyContact($n->getBooleanValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'mentionOnInvoice' => fn(ParseNode $n) => $o->setMentionOnInvoice($n->getBooleanValue()),
            'personalNumber' => fn(ParseNode $n) => $o->setPersonalNumber($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'portalAccess' => fn(ParseNode $n) => $o->setPortalAccess($n->getBooleanValue()),
            'profession' => fn(ParseNode $n) => $o->setProfession($n->getStringValue()),
            'relation' => fn(ParseNode $n) => $o->setRelation($n->getEnumValue(Contacts_relation::class)),
            'relationOther' => fn(ParseNode $n) => $o->setRelationOther($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the firstName property value. The firstName property
     * @return string|null
    */
    public function getFirstName(): ?string {
        return $this->firstName;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isEmergencyContact property value. The isEmergencyContact property
     * @return bool|null
    */
    public function getIsEmergencyContact(): ?bool {
        return $this->isEmergencyContact;
    }

    /**
     * Gets the lastName property value. The lastName property
     * @return string|null
    */
    public function getLastName(): ?string {
        return $this->lastName;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the mentionOnInvoice property value. The mentionOnInvoice property
     * @return bool|null
    */
    public function getMentionOnInvoice(): ?bool {
        return $this->mentionOnInvoice;
    }

    /**
     * Gets the personalNumber property value. The personalNumber property
     * @return string|null
    */
    public function getPersonalNumber(): ?string {
        return $this->personalNumber;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the portalAccess property value. The portalAccess property
     * @return bool|null
    */
    public function getPortalAccess(): ?bool {
        return $this->portalAccess;
    }

    /**
     * Gets the profession property value. The profession property
     * @return string|null
    */
    public function getProfession(): ?string {
        return $this->profession;
    }

    /**
     * Gets the relation property value. The relation property
     * @return Contacts_relation|null
    */
    public function getRelation(): ?Contacts_relation {
        return $this->relation;
    }

    /**
     * Gets the relationOther property value. The relationOther property
     * @return string|null
    */
    public function getRelationOther(): ?string {
        return $this->relationOther;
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
        $writer->writeStringValue('address', $this->getAddress());
        $writer->writeDateTimeValue('birthday', $this->getBirthday());
        $writer->writeStringValue('birthplace', $this->getBirthplace());
        $writer->writeStringValue('comments', $this->getComments());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isEmergencyContact', $this->getIsEmergencyContact());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeBooleanValue('mentionOnInvoice', $this->getMentionOnInvoice());
        $writer->writeStringValue('personalNumber', $this->getPersonalNumber());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeBooleanValue('portalAccess', $this->getPortalAccess());
        $writer->writeStringValue('profession', $this->getProfession());
        $writer->writeEnumValue('relation', $this->getRelation());
        $writer->writeStringValue('relationOther', $this->getRelationOther());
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
     * Sets the address property value. The address property
     * @param string|null $value Value to set for the address property.
    */
    public function setAddress(?string $value): void {
        $this->address = $value;
    }

    /**
     * Sets the birthday property value. The birthday property
     * @param DateTime|null $value Value to set for the birthday property.
    */
    public function setBirthday(?DateTime $value): void {
        $this->birthday = $value;
    }

    /**
     * Sets the birthplace property value. The birthplace property
     * @param string|null $value Value to set for the birthplace property.
    */
    public function setBirthplace(?string $value): void {
        $this->birthplace = $value;
    }

    /**
     * Sets the comments property value. The comments property
     * @param string|null $value Value to set for the comments property.
    */
    public function setComments(?string $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param Contacts_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?Contacts_customer $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the firstName property value. The firstName property
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isEmergencyContact property value. The isEmergencyContact property
     * @param bool|null $value Value to set for the isEmergencyContact property.
    */
    public function setIsEmergencyContact(?bool $value): void {
        $this->isEmergencyContact = $value;
    }

    /**
     * Sets the lastName property value. The lastName property
     * @param string|null $value Value to set for the lastName property.
    */
    public function setLastName(?string $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the mentionOnInvoice property value. The mentionOnInvoice property
     * @param bool|null $value Value to set for the mentionOnInvoice property.
    */
    public function setMentionOnInvoice(?bool $value): void {
        $this->mentionOnInvoice = $value;
    }

    /**
     * Sets the personalNumber property value. The personalNumber property
     * @param string|null $value Value to set for the personalNumber property.
    */
    public function setPersonalNumber(?string $value): void {
        $this->personalNumber = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the portalAccess property value. The portalAccess property
     * @param bool|null $value Value to set for the portalAccess property.
    */
    public function setPortalAccess(?bool $value): void {
        $this->portalAccess = $value;
    }

    /**
     * Sets the profession property value. The profession property
     * @param string|null $value Value to set for the profession property.
    */
    public function setProfession(?string $value): void {
        $this->profession = $value;
    }

    /**
     * Sets the relation property value. The relation property
     * @param Contacts_relation|null $value Value to set for the relation property.
    */
    public function setRelation(?Contacts_relation $value): void {
        $this->relation = $value;
    }

    /**
     * Sets the relationOther property value. The relationOther property
     * @param string|null $value Value to set for the relationOther property.
    */
    public function setRelationOther(?string $value): void {
        $this->relationOther = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
