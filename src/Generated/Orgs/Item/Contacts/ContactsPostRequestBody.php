<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactsPostRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ContactsPostRequestBody_address|null $address The address property
    */
    private ?ContactsPostRequestBody_address $address = null;
    
    /**
     * @var DateTime|null $birthday The birthday property
    */
    private ?DateTime $birthday = null;
    
    /**
     * @var ContactsPostRequestBody_birthplace|null $birthplace The birthplace property
    */
    private ?ContactsPostRequestBody_birthplace $birthplace = null;
    
    /**
     * @var ContactsPostRequestBody_comments|null $comments The comments property
    */
    private ?ContactsPostRequestBody_comments $comments = null;
    
    /**
     * @var ContactsPostRequestBody_country|null $country The country property
    */
    private ?ContactsPostRequestBody_country $country = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $identityDocumentScanId The identityDocumentScanId property
    */
    private ?string $identityDocumentScanId = null;
    
    /**
     * @var bool|null $isEmergencyContact The isEmergencyContact property
    */
    private ?bool $isEmergencyContact = null;
    
    /**
     * @var ContactsPostRequestBody_lastName|null $lastName The lastName property
    */
    private ?ContactsPostRequestBody_lastName $lastName = null;
    
    /**
     * @var ContactsPostRequestBody_locale|null $locale The locale property
    */
    private ?ContactsPostRequestBody_locale $locale = null;
    
    /**
     * @var bool|null $mentionOnInvoice The mentionOnInvoice property
    */
    private ?bool $mentionOnInvoice = null;
    
    /**
     * @var ContactsPostRequestBody_personalNumber|null $personalNumber The personalNumber property
    */
    private ?ContactsPostRequestBody_personalNumber $personalNumber = null;
    
    /**
     * @var ContactsPostRequestBody_phone|null $phone The phone property
    */
    private ?ContactsPostRequestBody_phone $phone = null;
    
    /**
     * @var bool|null $portalAccess The portalAccess property
    */
    private ?bool $portalAccess = null;
    
    /**
     * @var ContactsPostRequestBody_profession|null $profession The profession property
    */
    private ?ContactsPostRequestBody_profession $profession = null;
    
    /**
     * @var ContactsPostRequestBody_relation|null $relation The relation property
    */
    private ?ContactsPostRequestBody_relation $relation = null;
    
    /**
     * @var ContactsPostRequestBody_relationOther|null $relationOther The relationOther property
    */
    private ?ContactsPostRequestBody_relationOther $relationOther = null;
    
    /**
     * Instantiates a new ContactsPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPostRequestBody {
        return new ContactsPostRequestBody();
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
     * @return ContactsPostRequestBody_address|null
    */
    public function getAddress(): ?ContactsPostRequestBody_address {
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
     * @return ContactsPostRequestBody_birthplace|null
    */
    public function getBirthplace(): ?ContactsPostRequestBody_birthplace {
        return $this->birthplace;
    }

    /**
     * Gets the comments property value. The comments property
     * @return ContactsPostRequestBody_comments|null
    */
    public function getComments(): ?ContactsPostRequestBody_comments {
        return $this->comments;
    }

    /**
     * Gets the country property value. The country property
     * @return ContactsPostRequestBody_country|null
    */
    public function getCountry(): ?ContactsPostRequestBody_country {
        return $this->country;
    }

    /**
     * Gets the customerId property value. The customerId property
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([ContactsPostRequestBody_address::class, 'createFromDiscriminatorValue'])),
            'birthday' => fn(ParseNode $n) => $o->setBirthday($n->getDateTimeValue()),
            'birthplace' => fn(ParseNode $n) => $o->setBirthplace($n->getObjectValue([ContactsPostRequestBody_birthplace::class, 'createFromDiscriminatorValue'])),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getObjectValue([ContactsPostRequestBody_comments::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getObjectValue([ContactsPostRequestBody_country::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'identityDocumentScanId' => fn(ParseNode $n) => $o->setIdentityDocumentScanId($n->getStringValue()),
            'isEmergencyContact' => fn(ParseNode $n) => $o->setIsEmergencyContact($n->getBooleanValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getObjectValue([ContactsPostRequestBody_lastName::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getObjectValue([ContactsPostRequestBody_locale::class, 'createFromDiscriminatorValue'])),
            'mentionOnInvoice' => fn(ParseNode $n) => $o->setMentionOnInvoice($n->getBooleanValue()),
            'personalNumber' => fn(ParseNode $n) => $o->setPersonalNumber($n->getObjectValue([ContactsPostRequestBody_personalNumber::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([ContactsPostRequestBody_phone::class, 'createFromDiscriminatorValue'])),
            'portalAccess' => fn(ParseNode $n) => $o->setPortalAccess($n->getBooleanValue()),
            'profession' => fn(ParseNode $n) => $o->setProfession($n->getObjectValue([ContactsPostRequestBody_profession::class, 'createFromDiscriminatorValue'])),
            'relation' => fn(ParseNode $n) => $o->setRelation($n->getEnumValue(ContactsPostRequestBody_relation::class)),
            'relationOther' => fn(ParseNode $n) => $o->setRelationOther($n->getObjectValue([ContactsPostRequestBody_relationOther::class, 'createFromDiscriminatorValue'])),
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
     * Gets the identityDocumentScanId property value. The identityDocumentScanId property
     * @return string|null
    */
    public function getIdentityDocumentScanId(): ?string {
        return $this->identityDocumentScanId;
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
     * @return ContactsPostRequestBody_lastName|null
    */
    public function getLastName(): ?ContactsPostRequestBody_lastName {
        return $this->lastName;
    }

    /**
     * Gets the locale property value. The locale property
     * @return ContactsPostRequestBody_locale|null
    */
    public function getLocale(): ?ContactsPostRequestBody_locale {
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
     * @return ContactsPostRequestBody_personalNumber|null
    */
    public function getPersonalNumber(): ?ContactsPostRequestBody_personalNumber {
        return $this->personalNumber;
    }

    /**
     * Gets the phone property value. The phone property
     * @return ContactsPostRequestBody_phone|null
    */
    public function getPhone(): ?ContactsPostRequestBody_phone {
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
     * @return ContactsPostRequestBody_profession|null
    */
    public function getProfession(): ?ContactsPostRequestBody_profession {
        return $this->profession;
    }

    /**
     * Gets the relation property value. The relation property
     * @return ContactsPostRequestBody_relation|null
    */
    public function getRelation(): ?ContactsPostRequestBody_relation {
        return $this->relation;
    }

    /**
     * Gets the relationOther property value. The relationOther property
     * @return ContactsPostRequestBody_relationOther|null
    */
    public function getRelationOther(): ?ContactsPostRequestBody_relationOther {
        return $this->relationOther;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeDateTimeValue('birthday', $this->getBirthday());
        $writer->writeObjectValue('birthplace', $this->getBirthplace());
        $writer->writeObjectValue('comments', $this->getComments());
        $writer->writeObjectValue('country', $this->getCountry());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('identityDocumentScanId', $this->getIdentityDocumentScanId());
        $writer->writeBooleanValue('isEmergencyContact', $this->getIsEmergencyContact());
        $writer->writeObjectValue('lastName', $this->getLastName());
        $writer->writeObjectValue('locale', $this->getLocale());
        $writer->writeBooleanValue('mentionOnInvoice', $this->getMentionOnInvoice());
        $writer->writeObjectValue('personalNumber', $this->getPersonalNumber());
        $writer->writeObjectValue('phone', $this->getPhone());
        $writer->writeBooleanValue('portalAccess', $this->getPortalAccess());
        $writer->writeObjectValue('profession', $this->getProfession());
        $writer->writeEnumValue('relation', $this->getRelation());
        $writer->writeObjectValue('relationOther', $this->getRelationOther());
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
     * @param ContactsPostRequestBody_address|null $value Value to set for the address property.
    */
    public function setAddress(?ContactsPostRequestBody_address $value): void {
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
     * @param ContactsPostRequestBody_birthplace|null $value Value to set for the birthplace property.
    */
    public function setBirthplace(?ContactsPostRequestBody_birthplace $value): void {
        $this->birthplace = $value;
    }

    /**
     * Sets the comments property value. The comments property
     * @param ContactsPostRequestBody_comments|null $value Value to set for the comments property.
    */
    public function setComments(?ContactsPostRequestBody_comments $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param ContactsPostRequestBody_country|null $value Value to set for the country property.
    */
    public function setCountry(?ContactsPostRequestBody_country $value): void {
        $this->country = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the firstName property value. The firstName property
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the identityDocumentScanId property value. The identityDocumentScanId property
     * @param string|null $value Value to set for the identityDocumentScanId property.
    */
    public function setIdentityDocumentScanId(?string $value): void {
        $this->identityDocumentScanId = $value;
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
     * @param ContactsPostRequestBody_lastName|null $value Value to set for the lastName property.
    */
    public function setLastName(?ContactsPostRequestBody_lastName $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param ContactsPostRequestBody_locale|null $value Value to set for the locale property.
    */
    public function setLocale(?ContactsPostRequestBody_locale $value): void {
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
     * @param ContactsPostRequestBody_personalNumber|null $value Value to set for the personalNumber property.
    */
    public function setPersonalNumber(?ContactsPostRequestBody_personalNumber $value): void {
        $this->personalNumber = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param ContactsPostRequestBody_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?ContactsPostRequestBody_phone $value): void {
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
     * @param ContactsPostRequestBody_profession|null $value Value to set for the profession property.
    */
    public function setProfession(?ContactsPostRequestBody_profession $value): void {
        $this->profession = $value;
    }

    /**
     * Sets the relation property value. The relation property
     * @param ContactsPostRequestBody_relation|null $value Value to set for the relation property.
    */
    public function setRelation(?ContactsPostRequestBody_relation $value): void {
        $this->relation = $value;
    }

    /**
     * Sets the relationOther property value. The relationOther property
     * @param ContactsPostRequestBody_relationOther|null $value Value to set for the relationOther property.
    */
    public function setRelationOther(?ContactsPostRequestBody_relationOther $value): void {
        $this->relationOther = $value;
    }

}
