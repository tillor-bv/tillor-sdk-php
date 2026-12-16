<?php

namespace Tillor\Generated\Orgs\Item\Contacts\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactsPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ContactsPatchRequestBody_address|null $address The address property
    */
    private ?ContactsPatchRequestBody_address $address = null;
    
    /**
     * @var ContactsPatchRequestBody_birthday|null $birthday The birthday property
    */
    private ?ContactsPatchRequestBody_birthday $birthday = null;
    
    /**
     * @var ContactsPatchRequestBody_birthplace|null $birthplace The birthplace property
    */
    private ?ContactsPatchRequestBody_birthplace $birthplace = null;
    
    /**
     * @var ContactsPatchRequestBody_comments|null $comments The comments property
    */
    private ?ContactsPatchRequestBody_comments $comments = null;
    
    /**
     * @var ContactsPatchRequestBody_country|null $country The country property
    */
    private ?ContactsPatchRequestBody_country $country = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var bool|null $isEmergencyContact The isEmergencyContact property
    */
    private ?bool $isEmergencyContact = null;
    
    /**
     * @var ContactsPatchRequestBody_lastName|null $lastName The lastName property
    */
    private ?ContactsPatchRequestBody_lastName $lastName = null;
    
    /**
     * @var ContactsPatchRequestBody_locale|null $locale The locale property
    */
    private ?ContactsPatchRequestBody_locale $locale = null;
    
    /**
     * @var bool|null $mentionOnInvoice The mentionOnInvoice property
    */
    private ?bool $mentionOnInvoice = null;
    
    /**
     * @var ContactsPatchRequestBody_personalNumber|null $personalNumber The personalNumber property
    */
    private ?ContactsPatchRequestBody_personalNumber $personalNumber = null;
    
    /**
     * @var ContactsPatchRequestBody_phone|null $phone The phone property
    */
    private ?ContactsPatchRequestBody_phone $phone = null;
    
    /**
     * @var bool|null $portalAccess The portalAccess property
    */
    private ?bool $portalAccess = null;
    
    /**
     * @var ContactsPatchRequestBody_profession|null $profession The profession property
    */
    private ?ContactsPatchRequestBody_profession $profession = null;
    
    /**
     * @var ContactsPatchRequestBody_relation|null $relation The relation property
    */
    private ?ContactsPatchRequestBody_relation $relation = null;
    
    /**
     * @var ContactsPatchRequestBody_relationOther|null $relationOther The relationOther property
    */
    private ?ContactsPatchRequestBody_relationOther $relationOther = null;
    
    /**
     * Instantiates a new ContactsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactsPatchRequestBody {
        return new ContactsPatchRequestBody();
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
     * @return ContactsPatchRequestBody_address|null
    */
    public function getAddress(): ?ContactsPatchRequestBody_address {
        return $this->address;
    }

    /**
     * Gets the birthday property value. The birthday property
     * @return ContactsPatchRequestBody_birthday|null
    */
    public function getBirthday(): ?ContactsPatchRequestBody_birthday {
        return $this->birthday;
    }

    /**
     * Gets the birthplace property value. The birthplace property
     * @return ContactsPatchRequestBody_birthplace|null
    */
    public function getBirthplace(): ?ContactsPatchRequestBody_birthplace {
        return $this->birthplace;
    }

    /**
     * Gets the comments property value. The comments property
     * @return ContactsPatchRequestBody_comments|null
    */
    public function getComments(): ?ContactsPatchRequestBody_comments {
        return $this->comments;
    }

    /**
     * Gets the country property value. The country property
     * @return ContactsPatchRequestBody_country|null
    */
    public function getCountry(): ?ContactsPatchRequestBody_country {
        return $this->country;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([ContactsPatchRequestBody_address::class, 'createFromDiscriminatorValue'])),
            'birthday' => fn(ParseNode $n) => $o->setBirthday($n->getObjectValue([ContactsPatchRequestBody_birthday::class, 'createFromDiscriminatorValue'])),
            'birthplace' => fn(ParseNode $n) => $o->setBirthplace($n->getObjectValue([ContactsPatchRequestBody_birthplace::class, 'createFromDiscriminatorValue'])),
            'comments' => fn(ParseNode $n) => $o->setComments($n->getObjectValue([ContactsPatchRequestBody_comments::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getObjectValue([ContactsPatchRequestBody_country::class, 'createFromDiscriminatorValue'])),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'isEmergencyContact' => fn(ParseNode $n) => $o->setIsEmergencyContact($n->getBooleanValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getObjectValue([ContactsPatchRequestBody_lastName::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getObjectValue([ContactsPatchRequestBody_locale::class, 'createFromDiscriminatorValue'])),
            'mentionOnInvoice' => fn(ParseNode $n) => $o->setMentionOnInvoice($n->getBooleanValue()),
            'personalNumber' => fn(ParseNode $n) => $o->setPersonalNumber($n->getObjectValue([ContactsPatchRequestBody_personalNumber::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([ContactsPatchRequestBody_phone::class, 'createFromDiscriminatorValue'])),
            'portalAccess' => fn(ParseNode $n) => $o->setPortalAccess($n->getBooleanValue()),
            'profession' => fn(ParseNode $n) => $o->setProfession($n->getObjectValue([ContactsPatchRequestBody_profession::class, 'createFromDiscriminatorValue'])),
            'relation' => fn(ParseNode $n) => $o->setRelation($n->getObjectValue([ContactsPatchRequestBody_relation::class, 'createFromDiscriminatorValue'])),
            'relationOther' => fn(ParseNode $n) => $o->setRelationOther($n->getObjectValue([ContactsPatchRequestBody_relationOther::class, 'createFromDiscriminatorValue'])),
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
     * Gets the isEmergencyContact property value. The isEmergencyContact property
     * @return bool|null
    */
    public function getIsEmergencyContact(): ?bool {
        return $this->isEmergencyContact;
    }

    /**
     * Gets the lastName property value. The lastName property
     * @return ContactsPatchRequestBody_lastName|null
    */
    public function getLastName(): ?ContactsPatchRequestBody_lastName {
        return $this->lastName;
    }

    /**
     * Gets the locale property value. The locale property
     * @return ContactsPatchRequestBody_locale|null
    */
    public function getLocale(): ?ContactsPatchRequestBody_locale {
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
     * @return ContactsPatchRequestBody_personalNumber|null
    */
    public function getPersonalNumber(): ?ContactsPatchRequestBody_personalNumber {
        return $this->personalNumber;
    }

    /**
     * Gets the phone property value. The phone property
     * @return ContactsPatchRequestBody_phone|null
    */
    public function getPhone(): ?ContactsPatchRequestBody_phone {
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
     * @return ContactsPatchRequestBody_profession|null
    */
    public function getProfession(): ?ContactsPatchRequestBody_profession {
        return $this->profession;
    }

    /**
     * Gets the relation property value. The relation property
     * @return ContactsPatchRequestBody_relation|null
    */
    public function getRelation(): ?ContactsPatchRequestBody_relation {
        return $this->relation;
    }

    /**
     * Gets the relationOther property value. The relationOther property
     * @return ContactsPatchRequestBody_relationOther|null
    */
    public function getRelationOther(): ?ContactsPatchRequestBody_relationOther {
        return $this->relationOther;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeObjectValue('birthday', $this->getBirthday());
        $writer->writeObjectValue('birthplace', $this->getBirthplace());
        $writer->writeObjectValue('comments', $this->getComments());
        $writer->writeObjectValue('country', $this->getCountry());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeBooleanValue('isEmergencyContact', $this->getIsEmergencyContact());
        $writer->writeObjectValue('lastName', $this->getLastName());
        $writer->writeObjectValue('locale', $this->getLocale());
        $writer->writeBooleanValue('mentionOnInvoice', $this->getMentionOnInvoice());
        $writer->writeObjectValue('personalNumber', $this->getPersonalNumber());
        $writer->writeObjectValue('phone', $this->getPhone());
        $writer->writeBooleanValue('portalAccess', $this->getPortalAccess());
        $writer->writeObjectValue('profession', $this->getProfession());
        $writer->writeObjectValue('relation', $this->getRelation());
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
     * @param ContactsPatchRequestBody_address|null $value Value to set for the address property.
    */
    public function setAddress(?ContactsPatchRequestBody_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the birthday property value. The birthday property
     * @param ContactsPatchRequestBody_birthday|null $value Value to set for the birthday property.
    */
    public function setBirthday(?ContactsPatchRequestBody_birthday $value): void {
        $this->birthday = $value;
    }

    /**
     * Sets the birthplace property value. The birthplace property
     * @param ContactsPatchRequestBody_birthplace|null $value Value to set for the birthplace property.
    */
    public function setBirthplace(?ContactsPatchRequestBody_birthplace $value): void {
        $this->birthplace = $value;
    }

    /**
     * Sets the comments property value. The comments property
     * @param ContactsPatchRequestBody_comments|null $value Value to set for the comments property.
    */
    public function setComments(?ContactsPatchRequestBody_comments $value): void {
        $this->comments = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param ContactsPatchRequestBody_country|null $value Value to set for the country property.
    */
    public function setCountry(?ContactsPatchRequestBody_country $value): void {
        $this->country = $value;
    }

    /**
     * Sets the firstName property value. The firstName property
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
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
     * @param ContactsPatchRequestBody_lastName|null $value Value to set for the lastName property.
    */
    public function setLastName(?ContactsPatchRequestBody_lastName $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param ContactsPatchRequestBody_locale|null $value Value to set for the locale property.
    */
    public function setLocale(?ContactsPatchRequestBody_locale $value): void {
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
     * @param ContactsPatchRequestBody_personalNumber|null $value Value to set for the personalNumber property.
    */
    public function setPersonalNumber(?ContactsPatchRequestBody_personalNumber $value): void {
        $this->personalNumber = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param ContactsPatchRequestBody_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?ContactsPatchRequestBody_phone $value): void {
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
     * @param ContactsPatchRequestBody_profession|null $value Value to set for the profession property.
    */
    public function setProfession(?ContactsPatchRequestBody_profession $value): void {
        $this->profession = $value;
    }

    /**
     * Sets the relation property value. The relation property
     * @param ContactsPatchRequestBody_relation|null $value Value to set for the relation property.
    */
    public function setRelation(?ContactsPatchRequestBody_relation $value): void {
        $this->relation = $value;
    }

    /**
     * Sets the relationOther property value. The relationOther property
     * @param ContactsPatchRequestBody_relationOther|null $value Value to set for the relationOther property.
    */
    public function setRelationOther(?ContactsPatchRequestBody_relationOther $value): void {
        $this->relationOther = $value;
    }

}
