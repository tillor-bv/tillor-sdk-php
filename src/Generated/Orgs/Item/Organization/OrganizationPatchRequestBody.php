<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationPatchRequestBody implements Parsable 
{
    /**
     * @var array<string>|null $accountantEmails The accountantEmails property
    */
    private ?array $accountantEmails = null;
    
    /**
     * @var OrganizationPatchRequestBody_address|null $address The address property
    */
    private ?OrganizationPatchRequestBody_address $address = null;
    
    /**
     * @var OrganizationPatchRequestBody_bic|null $bic The bic property
    */
    private ?OrganizationPatchRequestBody_bic $bic = null;
    
    /**
     * @var OrganizationPatchRequestBody_city|null $city The city property
    */
    private ?OrganizationPatchRequestBody_city $city = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var OrganizationPatchRequestBody_currency|null $currency The currency property
    */
    private ?OrganizationPatchRequestBody_currency $currency = null;
    
    /**
     * @var OrganizationPatchRequestBody_email|null $email The email property
    */
    private ?OrganizationPatchRequestBody_email $email = null;
    
    /**
     * @var OrganizationPatchRequestBody_iban|null $iban The iban property
    */
    private ?OrganizationPatchRequestBody_iban $iban = null;
    
    /**
     * @var OrganizationPatchRequestBody_legalForm|null $legalForm The legalForm property
    */
    private ?OrganizationPatchRequestBody_legalForm $legalForm = null;
    
    /**
     * @var OrganizationPatchRequestBody_legalName|null $legalName The legalName property
    */
    private ?OrganizationPatchRequestBody_legalName $legalName = null;
    
    /**
     * @var OrganizationPatchRequestBody_locale|null $locale The locale property
    */
    private ?OrganizationPatchRequestBody_locale $locale = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var OrganizationPatchRequestBody_phone|null $phone The phone property
    */
    private ?OrganizationPatchRequestBody_phone $phone = null;
    
    /**
     * @var OrganizationPatchRequestBody_supportEmail|null $supportEmail The supportEmail property
    */
    private ?OrganizationPatchRequestBody_supportEmail $supportEmail = null;
    
    /**
     * @var OrganizationPatchRequestBody_vatNumber|null $vatNumber The vatNumber property
    */
    private ?OrganizationPatchRequestBody_vatNumber $vatNumber = null;
    
    /**
     * @var OrganizationPatchRequestBody_website|null $website The website property
    */
    private ?OrganizationPatchRequestBody_website $website = null;
    
    /**
     * @var OrganizationPatchRequestBody_zipCode|null $zipCode The zipCode property
    */
    private ?OrganizationPatchRequestBody_zipCode $zipCode = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchRequestBody {
        return new OrganizationPatchRequestBody();
    }

    /**
     * Gets the accountantEmails property value. The accountantEmails property
     * @return array<string>|null
    */
    public function getAccountantEmails(): ?array {
        return $this->accountantEmails;
    }

    /**
     * Gets the address property value. The address property
     * @return OrganizationPatchRequestBody_address|null
    */
    public function getAddress(): ?OrganizationPatchRequestBody_address {
        return $this->address;
    }

    /**
     * Gets the bic property value. The bic property
     * @return OrganizationPatchRequestBody_bic|null
    */
    public function getBic(): ?OrganizationPatchRequestBody_bic {
        return $this->bic;
    }

    /**
     * Gets the city property value. The city property
     * @return OrganizationPatchRequestBody_city|null
    */
    public function getCity(): ?OrganizationPatchRequestBody_city {
        return $this->city;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the currency property value. The currency property
     * @return OrganizationPatchRequestBody_currency|null
    */
    public function getCurrency(): ?OrganizationPatchRequestBody_currency {
        return $this->currency;
    }

    /**
     * Gets the email property value. The email property
     * @return OrganizationPatchRequestBody_email|null
    */
    public function getEmail(): ?OrganizationPatchRequestBody_email {
        return $this->email;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accountantEmails' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAccountantEmails($val);
            },
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([OrganizationPatchRequestBody_address::class, 'createFromDiscriminatorValue'])),
            'bic' => fn(ParseNode $n) => $o->setBic($n->getObjectValue([OrganizationPatchRequestBody_bic::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getObjectValue([OrganizationPatchRequestBody_city::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getEnumValue(OrganizationPatchRequestBody_currency::class)),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([OrganizationPatchRequestBody_email::class, 'createFromDiscriminatorValue'])),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getObjectValue([OrganizationPatchRequestBody_iban::class, 'createFromDiscriminatorValue'])),
            'legalForm' => fn(ParseNode $n) => $o->setLegalForm($n->getObjectValue([OrganizationPatchRequestBody_legalForm::class, 'createFromDiscriminatorValue'])),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getObjectValue([OrganizationPatchRequestBody_legalName::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getEnumValue(OrganizationPatchRequestBody_locale::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([OrganizationPatchRequestBody_phone::class, 'createFromDiscriminatorValue'])),
            'supportEmail' => fn(ParseNode $n) => $o->setSupportEmail($n->getObjectValue([OrganizationPatchRequestBody_supportEmail::class, 'createFromDiscriminatorValue'])),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getObjectValue([OrganizationPatchRequestBody_vatNumber::class, 'createFromDiscriminatorValue'])),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getObjectValue([OrganizationPatchRequestBody_website::class, 'createFromDiscriminatorValue'])),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getObjectValue([OrganizationPatchRequestBody_zipCode::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return OrganizationPatchRequestBody_iban|null
    */
    public function getIban(): ?OrganizationPatchRequestBody_iban {
        return $this->iban;
    }

    /**
     * Gets the legalForm property value. The legalForm property
     * @return OrganizationPatchRequestBody_legalForm|null
    */
    public function getLegalForm(): ?OrganizationPatchRequestBody_legalForm {
        return $this->legalForm;
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return OrganizationPatchRequestBody_legalName|null
    */
    public function getLegalName(): ?OrganizationPatchRequestBody_legalName {
        return $this->legalName;
    }

    /**
     * Gets the locale property value. The locale property
     * @return OrganizationPatchRequestBody_locale|null
    */
    public function getLocale(): ?OrganizationPatchRequestBody_locale {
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
     * @return OrganizationPatchRequestBody_phone|null
    */
    public function getPhone(): ?OrganizationPatchRequestBody_phone {
        return $this->phone;
    }

    /**
     * Gets the supportEmail property value. The supportEmail property
     * @return OrganizationPatchRequestBody_supportEmail|null
    */
    public function getSupportEmail(): ?OrganizationPatchRequestBody_supportEmail {
        return $this->supportEmail;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return OrganizationPatchRequestBody_vatNumber|null
    */
    public function getVatNumber(): ?OrganizationPatchRequestBody_vatNumber {
        return $this->vatNumber;
    }

    /**
     * Gets the website property value. The website property
     * @return OrganizationPatchRequestBody_website|null
    */
    public function getWebsite(): ?OrganizationPatchRequestBody_website {
        return $this->website;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return OrganizationPatchRequestBody_zipCode|null
    */
    public function getZipCode(): ?OrganizationPatchRequestBody_zipCode {
        return $this->zipCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('accountantEmails', $this->getAccountantEmails());
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeObjectValue('bic', $this->getBic());
        $writer->writeObjectValue('city', $this->getCity());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeEnumValue('currency', $this->getCurrency());
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeObjectValue('iban', $this->getIban());
        $writer->writeObjectValue('legalForm', $this->getLegalForm());
        $writer->writeObjectValue('legalName', $this->getLegalName());
        $writer->writeEnumValue('locale', $this->getLocale());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('phone', $this->getPhone());
        $writer->writeObjectValue('supportEmail', $this->getSupportEmail());
        $writer->writeObjectValue('vatNumber', $this->getVatNumber());
        $writer->writeObjectValue('website', $this->getWebsite());
        $writer->writeObjectValue('zipCode', $this->getZipCode());
    }

    /**
     * Sets the accountantEmails property value. The accountantEmails property
     * @param array<string>|null $value Value to set for the accountantEmails property.
    */
    public function setAccountantEmails(?array $value): void {
        $this->accountantEmails = $value;
    }

    /**
     * Sets the address property value. The address property
     * @param OrganizationPatchRequestBody_address|null $value Value to set for the address property.
    */
    public function setAddress(?OrganizationPatchRequestBody_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the bic property value. The bic property
     * @param OrganizationPatchRequestBody_bic|null $value Value to set for the bic property.
    */
    public function setBic(?OrganizationPatchRequestBody_bic $value): void {
        $this->bic = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param OrganizationPatchRequestBody_city|null $value Value to set for the city property.
    */
    public function setCity(?OrganizationPatchRequestBody_city $value): void {
        $this->city = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param OrganizationPatchRequestBody_currency|null $value Value to set for the currency property.
    */
    public function setCurrency(?OrganizationPatchRequestBody_currency $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param OrganizationPatchRequestBody_email|null $value Value to set for the email property.
    */
    public function setEmail(?OrganizationPatchRequestBody_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param OrganizationPatchRequestBody_iban|null $value Value to set for the iban property.
    */
    public function setIban(?OrganizationPatchRequestBody_iban $value): void {
        $this->iban = $value;
    }

    /**
     * Sets the legalForm property value. The legalForm property
     * @param OrganizationPatchRequestBody_legalForm|null $value Value to set for the legalForm property.
    */
    public function setLegalForm(?OrganizationPatchRequestBody_legalForm $value): void {
        $this->legalForm = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param OrganizationPatchRequestBody_legalName|null $value Value to set for the legalName property.
    */
    public function setLegalName(?OrganizationPatchRequestBody_legalName $value): void {
        $this->legalName = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param OrganizationPatchRequestBody_locale|null $value Value to set for the locale property.
    */
    public function setLocale(?OrganizationPatchRequestBody_locale $value): void {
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
     * @param OrganizationPatchRequestBody_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?OrganizationPatchRequestBody_phone $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the supportEmail property value. The supportEmail property
     * @param OrganizationPatchRequestBody_supportEmail|null $value Value to set for the supportEmail property.
    */
    public function setSupportEmail(?OrganizationPatchRequestBody_supportEmail $value): void {
        $this->supportEmail = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param OrganizationPatchRequestBody_vatNumber|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?OrganizationPatchRequestBody_vatNumber $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param OrganizationPatchRequestBody_website|null $value Value to set for the website property.
    */
    public function setWebsite(?OrganizationPatchRequestBody_website $value): void {
        $this->website = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param OrganizationPatchRequestBody_zipCode|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?OrganizationPatchRequestBody_zipCode $value): void {
        $this->zipCode = $value;
    }

}
