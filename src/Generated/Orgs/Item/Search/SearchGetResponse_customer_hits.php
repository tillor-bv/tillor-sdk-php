<?php

namespace Tillor\Generated\Orgs\Item\Search;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SearchGetResponse_customer_hits implements AdditionalDataHolder, Parsable, \JsonSerializable 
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
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var bool|null $consentToCommunications The consentToCommunications property
    */
    private ?bool $consentToCommunications = null;
    
    /**
     * @var bool|null $consentToMarketing The consentToMarketing property
    */
    private ?bool $consentToMarketing = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var SearchGetResponse_customer_hits_customerType|null $customerType The customerType property
    */
    private ?SearchGetResponse_customer_hits_customerType $customerType = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var float|null $displayId The displayId property
    */
    private ?float $displayId = null;
    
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
     * @var string|null $lastName The lastName property
    */
    private ?string $lastName = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var string|null $notes The notes property
    */
    private ?string $notes = null;
    
    /**
     * @var string|null $personalNumber The personalNumber property
    */
    private ?string $personalNumber = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $profession The profession property
    */
    private ?string $profession = null;
    
    /**
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var string|null $state The state property
    */
    private ?string $state = null;
    
    /**
     * @var SearchGetResponse_customer_hits_status|null $status The status property
    */
    private ?SearchGetResponse_customer_hits_status $status = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * @var string|null $vatNumber The vatNumber property
    */
    private ?string $vatNumber = null;
    
    /**
     * @var string|null $zipCode The zipCode property
    */
    private ?string $zipCode = null;
    
    /**
     * Instantiates a new SearchGetResponse_customer_hits and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SearchGetResponse_customer_hits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SearchGetResponse_customer_hits {
        return new SearchGetResponse_customer_hits();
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
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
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
     * Gets the customerType property value. The customerType property
     * @return SearchGetResponse_customer_hits_customerType|null
    */
    public function getCustomerType(): ?SearchGetResponse_customer_hits_customerType {
        return $this->customerType;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the displayId property value. The displayId property
     * @return float|null
    */
    public function getDisplayId(): ?float {
        return $this->displayId;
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
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'consentToCommunications' => fn(ParseNode $n) => $o->setConsentToCommunications($n->getBooleanValue()),
            'consentToMarketing' => fn(ParseNode $n) => $o->setConsentToMarketing($n->getBooleanValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerType' => fn(ParseNode $n) => $o->setCustomerType($n->getEnumValue(SearchGetResponse_customer_hits_customerType::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'displayId' => fn(ParseNode $n) => $o->setDisplayId($n->getFloatValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'personalNumber' => fn(ParseNode $n) => $o->setPersonalNumber($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'profession' => fn(ParseNode $n) => $o->setProfession($n->getStringValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SearchGetResponse_customer_hits_status::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getStringValue()),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getStringValue()),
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
     * Gets the notes property value. The notes property
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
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
     * Gets the profession property value. The profession property
     * @return string|null
    */
    public function getProfession(): ?string {
        return $this->profession;
    }

    /**
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Gets the state property value. The state property
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Gets the status property value. The status property
     * @return SearchGetResponse_customer_hits_status|null
    */
    public function getStatus(): ?SearchGetResponse_customer_hits_status {
        return $this->status;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return string|null
    */
    public function getVatNumber(): ?string {
        return $this->vatNumber;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return string|null
    */
    public function getZipCode(): ?string {
        return $this->zipCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('address', $this->getAddress());
        $writer->writeDateTimeValue('birthday', $this->getBirthday());
        $writer->writeStringValue('birthplace', $this->getBirthplace());
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeBooleanValue('consentToCommunications', $this->getConsentToCommunications());
        $writer->writeBooleanValue('consentToMarketing', $this->getConsentToMarketing());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeEnumValue('customerType', $this->getCustomerType());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeFloatValue('displayId', $this->getDisplayId());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeStringValue('personalNumber', $this->getPersonalNumber());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('profession', $this->getProfession());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeStringValue('state', $this->getState());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeStringValue('vatNumber', $this->getVatNumber());
        $writer->writeStringValue('zipCode', $this->getZipCode());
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
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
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
     * Sets the customerType property value. The customerType property
     * @param SearchGetResponse_customer_hits_customerType|null $value Value to set for the customerType property.
    */
    public function setCustomerType(?SearchGetResponse_customer_hits_customerType $value): void {
        $this->customerType = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the displayId property value. The displayId property
     * @param float|null $value Value to set for the displayId property.
    */
    public function setDisplayId(?float $value): void {
        $this->displayId = $value;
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
     * Sets the notes property value. The notes property
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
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
     * Sets the profession property value. The profession property
     * @param string|null $value Value to set for the profession property.
    */
    public function setProfession(?string $value): void {
        $this->profession = $value;
    }

    /**
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SearchGetResponse_customer_hits_status|null $value Value to set for the status property.
    */
    public function setStatus(?SearchGetResponse_customer_hits_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param string|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?string $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param string|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?string $value): void {
        $this->zipCode = $value;
    }

}
