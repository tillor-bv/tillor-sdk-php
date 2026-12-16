<?php

namespace Tillor\Generated\Orgs\Item\Customers\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CustomerPatchRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CustomerPatchRequestBody_address|null $address The address property
    */
    private ?CustomerPatchRequestBody_address $address = null;
    
    /**
     * @var CustomerPatchRequestBody_birthday|null $birthday The birthday property
    */
    private ?CustomerPatchRequestBody_birthday $birthday = null;
    
    /**
     * @var CustomerPatchRequestBody_birthplace|null $birthplace The birthplace property
    */
    private ?CustomerPatchRequestBody_birthplace $birthplace = null;
    
    /**
     * @var CustomerPatchRequestBody_city|null $city The city property
    */
    private ?CustomerPatchRequestBody_city $city = null;
    
    /**
     * @var bool|null $consentToCommunications The consentToCommunications property
    */
    private ?bool $consentToCommunications = null;
    
    /**
     * @var bool|null $consentToMarketing The consentToMarketing property
    */
    private ?bool $consentToMarketing = null;
    
    /**
     * @var CustomerPatchRequestBody_country|null $country The country property
    */
    private ?CustomerPatchRequestBody_country $country = null;
    
    /**
     * @var CustomerPatchRequestBody_customerType|null $customerType The customerType property
    */
    private ?CustomerPatchRequestBody_customerType $customerType = null;
    
    /**
     * @var CustomerPatchRequestBody_customFields|null $customFields The customFields property
    */
    private ?CustomerPatchRequestBody_customFields $customFields = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var CustomerPatchRequestBody_lastName|null $lastName The lastName property
    */
    private ?CustomerPatchRequestBody_lastName $lastName = null;
    
    /**
     * @var CustomerPatchRequestBody_locale|null $locale The locale property
    */
    private ?CustomerPatchRequestBody_locale $locale = null;
    
    /**
     * @var CustomerPatchRequestBody_notes|null $notes The notes property
    */
    private ?CustomerPatchRequestBody_notes $notes = null;
    
    /**
     * @var CustomerPatchRequestBody_personalNumber|null $personalNumber The personalNumber property
    */
    private ?CustomerPatchRequestBody_personalNumber $personalNumber = null;
    
    /**
     * @var CustomerPatchRequestBody_phone|null $phone The phone property
    */
    private ?CustomerPatchRequestBody_phone $phone = null;
    
    /**
     * @var CustomerPatchRequestBody_profession|null $profession The profession property
    */
    private ?CustomerPatchRequestBody_profession $profession = null;
    
    /**
     * @var CustomerPatchRequestBody_state|null $state The state property
    */
    private ?CustomerPatchRequestBody_state $state = null;
    
    /**
     * @var CustomerPatchRequestBody_status|null $status The status property
    */
    private ?CustomerPatchRequestBody_status $status = null;
    
    /**
     * @var CustomerPatchRequestBody_vatNumber|null $vatNumber The vatNumber property
    */
    private ?CustomerPatchRequestBody_vatNumber $vatNumber = null;
    
    /**
     * @var CustomerPatchRequestBody_zipCode|null $zipCode The zipCode property
    */
    private ?CustomerPatchRequestBody_zipCode $zipCode = null;
    
    /**
     * Instantiates a new CustomerPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CustomerPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CustomerPatchRequestBody {
        return new CustomerPatchRequestBody();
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
     * @return CustomerPatchRequestBody_address|null
    */
    public function getAddress(): ?CustomerPatchRequestBody_address {
        return $this->address;
    }

    /**
     * Gets the birthday property value. The birthday property
     * @return CustomerPatchRequestBody_birthday|null
    */
    public function getBirthday(): ?CustomerPatchRequestBody_birthday {
        return $this->birthday;
    }

    /**
     * Gets the birthplace property value. The birthplace property
     * @return CustomerPatchRequestBody_birthplace|null
    */
    public function getBirthplace(): ?CustomerPatchRequestBody_birthplace {
        return $this->birthplace;
    }

    /**
     * Gets the city property value. The city property
     * @return CustomerPatchRequestBody_city|null
    */
    public function getCity(): ?CustomerPatchRequestBody_city {
        return $this->city;
    }

    /**
     * Gets the consentToCommunications property value. The consentToCommunications property
     * @return bool|null
    */
    public function getConsentToCommunications(): ?bool {
        return $this->consentToCommunications;
    }

    /**
     * Gets the consentToMarketing property value. The consentToMarketing property
     * @return bool|null
    */
    public function getConsentToMarketing(): ?bool {
        return $this->consentToMarketing;
    }

    /**
     * Gets the country property value. The country property
     * @return CustomerPatchRequestBody_country|null
    */
    public function getCountry(): ?CustomerPatchRequestBody_country {
        return $this->country;
    }

    /**
     * Gets the customerType property value. The customerType property
     * @return CustomerPatchRequestBody_customerType|null
    */
    public function getCustomerType(): ?CustomerPatchRequestBody_customerType {
        return $this->customerType;
    }

    /**
     * Gets the customFields property value. The customFields property
     * @return CustomerPatchRequestBody_customFields|null
    */
    public function getCustomFields(): ?CustomerPatchRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([CustomerPatchRequestBody_address::class, 'createFromDiscriminatorValue'])),
            'birthday' => fn(ParseNode $n) => $o->setBirthday($n->getObjectValue([CustomerPatchRequestBody_birthday::class, 'createFromDiscriminatorValue'])),
            'birthplace' => fn(ParseNode $n) => $o->setBirthplace($n->getObjectValue([CustomerPatchRequestBody_birthplace::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getObjectValue([CustomerPatchRequestBody_city::class, 'createFromDiscriminatorValue'])),
            'consentToCommunications' => fn(ParseNode $n) => $o->setConsentToCommunications($n->getBooleanValue()),
            'consentToMarketing' => fn(ParseNode $n) => $o->setConsentToMarketing($n->getBooleanValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getObjectValue([CustomerPatchRequestBody_country::class, 'createFromDiscriminatorValue'])),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([CustomerPatchRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'customerType' => fn(ParseNode $n) => $o->setCustomerType($n->getEnumValue(CustomerPatchRequestBody_customerType::class)),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getObjectValue([CustomerPatchRequestBody_lastName::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getObjectValue([CustomerPatchRequestBody_locale::class, 'createFromDiscriminatorValue'])),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getObjectValue([CustomerPatchRequestBody_notes::class, 'createFromDiscriminatorValue'])),
            'personalNumber' => fn(ParseNode $n) => $o->setPersonalNumber($n->getObjectValue([CustomerPatchRequestBody_personalNumber::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([CustomerPatchRequestBody_phone::class, 'createFromDiscriminatorValue'])),
            'profession' => fn(ParseNode $n) => $o->setProfession($n->getObjectValue([CustomerPatchRequestBody_profession::class, 'createFromDiscriminatorValue'])),
            'state' => fn(ParseNode $n) => $o->setState($n->getObjectValue([CustomerPatchRequestBody_state::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CustomerPatchRequestBody_status::class)),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getObjectValue([CustomerPatchRequestBody_vatNumber::class, 'createFromDiscriminatorValue'])),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getObjectValue([CustomerPatchRequestBody_zipCode::class, 'createFromDiscriminatorValue'])),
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
     * Gets the lastName property value. The lastName property
     * @return CustomerPatchRequestBody_lastName|null
    */
    public function getLastName(): ?CustomerPatchRequestBody_lastName {
        return $this->lastName;
    }

    /**
     * Gets the locale property value. The locale property
     * @return CustomerPatchRequestBody_locale|null
    */
    public function getLocale(): ?CustomerPatchRequestBody_locale {
        return $this->locale;
    }

    /**
     * Gets the notes property value. The notes property
     * @return CustomerPatchRequestBody_notes|null
    */
    public function getNotes(): ?CustomerPatchRequestBody_notes {
        return $this->notes;
    }

    /**
     * Gets the personalNumber property value. The personalNumber property
     * @return CustomerPatchRequestBody_personalNumber|null
    */
    public function getPersonalNumber(): ?CustomerPatchRequestBody_personalNumber {
        return $this->personalNumber;
    }

    /**
     * Gets the phone property value. The phone property
     * @return CustomerPatchRequestBody_phone|null
    */
    public function getPhone(): ?CustomerPatchRequestBody_phone {
        return $this->phone;
    }

    /**
     * Gets the profession property value. The profession property
     * @return CustomerPatchRequestBody_profession|null
    */
    public function getProfession(): ?CustomerPatchRequestBody_profession {
        return $this->profession;
    }

    /**
     * Gets the state property value. The state property
     * @return CustomerPatchRequestBody_state|null
    */
    public function getState(): ?CustomerPatchRequestBody_state {
        return $this->state;
    }

    /**
     * Gets the status property value. The status property
     * @return CustomerPatchRequestBody_status|null
    */
    public function getStatus(): ?CustomerPatchRequestBody_status {
        return $this->status;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return CustomerPatchRequestBody_vatNumber|null
    */
    public function getVatNumber(): ?CustomerPatchRequestBody_vatNumber {
        return $this->vatNumber;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return CustomerPatchRequestBody_zipCode|null
    */
    public function getZipCode(): ?CustomerPatchRequestBody_zipCode {
        return $this->zipCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeObjectValue('birthday', $this->getBirthday());
        $writer->writeObjectValue('birthplace', $this->getBirthplace());
        $writer->writeObjectValue('city', $this->getCity());
        $writer->writeBooleanValue('consentToCommunications', $this->getConsentToCommunications());
        $writer->writeBooleanValue('consentToMarketing', $this->getConsentToMarketing());
        $writer->writeObjectValue('country', $this->getCountry());
        $writer->writeEnumValue('customerType', $this->getCustomerType());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeObjectValue('lastName', $this->getLastName());
        $writer->writeObjectValue('locale', $this->getLocale());
        $writer->writeObjectValue('notes', $this->getNotes());
        $writer->writeObjectValue('personalNumber', $this->getPersonalNumber());
        $writer->writeObjectValue('phone', $this->getPhone());
        $writer->writeObjectValue('profession', $this->getProfession());
        $writer->writeObjectValue('state', $this->getState());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('vatNumber', $this->getVatNumber());
        $writer->writeObjectValue('zipCode', $this->getZipCode());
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
     * @param CustomerPatchRequestBody_address|null $value Value to set for the address property.
    */
    public function setAddress(?CustomerPatchRequestBody_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the birthday property value. The birthday property
     * @param CustomerPatchRequestBody_birthday|null $value Value to set for the birthday property.
    */
    public function setBirthday(?CustomerPatchRequestBody_birthday $value): void {
        $this->birthday = $value;
    }

    /**
     * Sets the birthplace property value. The birthplace property
     * @param CustomerPatchRequestBody_birthplace|null $value Value to set for the birthplace property.
    */
    public function setBirthplace(?CustomerPatchRequestBody_birthplace $value): void {
        $this->birthplace = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param CustomerPatchRequestBody_city|null $value Value to set for the city property.
    */
    public function setCity(?CustomerPatchRequestBody_city $value): void {
        $this->city = $value;
    }

    /**
     * Sets the consentToCommunications property value. The consentToCommunications property
     * @param bool|null $value Value to set for the consentToCommunications property.
    */
    public function setConsentToCommunications(?bool $value): void {
        $this->consentToCommunications = $value;
    }

    /**
     * Sets the consentToMarketing property value. The consentToMarketing property
     * @param bool|null $value Value to set for the consentToMarketing property.
    */
    public function setConsentToMarketing(?bool $value): void {
        $this->consentToMarketing = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param CustomerPatchRequestBody_country|null $value Value to set for the country property.
    */
    public function setCountry(?CustomerPatchRequestBody_country $value): void {
        $this->country = $value;
    }

    /**
     * Sets the customerType property value. The customerType property
     * @param CustomerPatchRequestBody_customerType|null $value Value to set for the customerType property.
    */
    public function setCustomerType(?CustomerPatchRequestBody_customerType $value): void {
        $this->customerType = $value;
    }

    /**
     * Sets the customFields property value. The customFields property
     * @param CustomerPatchRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?CustomerPatchRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the firstName property value. The firstName property
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the lastName property value. The lastName property
     * @param CustomerPatchRequestBody_lastName|null $value Value to set for the lastName property.
    */
    public function setLastName(?CustomerPatchRequestBody_lastName $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param CustomerPatchRequestBody_locale|null $value Value to set for the locale property.
    */
    public function setLocale(?CustomerPatchRequestBody_locale $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the notes property value. The notes property
     * @param CustomerPatchRequestBody_notes|null $value Value to set for the notes property.
    */
    public function setNotes(?CustomerPatchRequestBody_notes $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the personalNumber property value. The personalNumber property
     * @param CustomerPatchRequestBody_personalNumber|null $value Value to set for the personalNumber property.
    */
    public function setPersonalNumber(?CustomerPatchRequestBody_personalNumber $value): void {
        $this->personalNumber = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param CustomerPatchRequestBody_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?CustomerPatchRequestBody_phone $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the profession property value. The profession property
     * @param CustomerPatchRequestBody_profession|null $value Value to set for the profession property.
    */
    public function setProfession(?CustomerPatchRequestBody_profession $value): void {
        $this->profession = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param CustomerPatchRequestBody_state|null $value Value to set for the state property.
    */
    public function setState(?CustomerPatchRequestBody_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CustomerPatchRequestBody_status|null $value Value to set for the status property.
    */
    public function setStatus(?CustomerPatchRequestBody_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param CustomerPatchRequestBody_vatNumber|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?CustomerPatchRequestBody_vatNumber $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param CustomerPatchRequestBody_zipCode|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?CustomerPatchRequestBody_zipCode $value): void {
        $this->zipCode = $value;
    }

}
