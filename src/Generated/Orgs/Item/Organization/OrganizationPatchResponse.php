<?php

namespace Tillor\Generated\Orgs\Item\Organization;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OrganizationPatchResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string>|null $accountantEmails The accountantEmails property
    */
    private ?array $accountantEmails = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var OrganizationPatchResponse_address|null $address The address property
    */
    private ?OrganizationPatchResponse_address $address = null;
    
    /**
     * @var OrganizationPatchResponse_backgroundImage|null $backgroundImage The backgroundImage property
    */
    private ?OrganizationPatchResponse_backgroundImage $backgroundImage = null;
    
    /**
     * @var OrganizationPatchResponse_bic|null $bic The bic property
    */
    private ?OrganizationPatchResponse_bic $bic = null;
    
    /**
     * @var OrganizationPatchResponse_city|null $city The city property
    */
    private ?OrganizationPatchResponse_city $city = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var OrganizationPatchResponse_email|null $email The email property
    */
    private ?OrganizationPatchResponse_email $email = null;
    
    /**
     * @var OrganizationPatchResponse_iban|null $iban The iban property
    */
    private ?OrganizationPatchResponse_iban $iban = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var OrganizationPatchResponse_legalForm|null $legalForm The legalForm property
    */
    private ?OrganizationPatchResponse_legalForm $legalForm = null;
    
    /**
     * @var OrganizationPatchResponse_legalName|null $legalName The legalName property
    */
    private ?OrganizationPatchResponse_legalName $legalName = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var OrganizationPatchResponse_logo|null $logo The logo property
    */
    private ?OrganizationPatchResponse_logo $logo = null;
    
    /**
     * @var bool|null $maintenanceMode The maintenanceMode property
    */
    private ?bool $maintenanceMode = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var OrganizationPatchResponse_phone|null $phone The phone property
    */
    private ?OrganizationPatchResponse_phone $phone = null;
    
    /**
     * @var OrganizationPatchResponse_supportEmail|null $supportEmail The supportEmail property
    */
    private ?OrganizationPatchResponse_supportEmail $supportEmail = null;
    
    /**
     * @var OrganizationPatchResponse_vatNumber|null $vatNumber The vatNumber property
    */
    private ?OrganizationPatchResponse_vatNumber $vatNumber = null;
    
    /**
     * @var OrganizationPatchResponse_website|null $website The website property
    */
    private ?OrganizationPatchResponse_website $website = null;
    
    /**
     * @var OrganizationPatchResponse_zipCode|null $zipCode The zipCode property
    */
    private ?OrganizationPatchResponse_zipCode $zipCode = null;
    
    /**
     * Instantiates a new OrganizationPatchResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationPatchResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationPatchResponse {
        return new OrganizationPatchResponse();
    }

    /**
     * Gets the accountantEmails property value. The accountantEmails property
     * @return array<string>|null
    */
    public function getAccountantEmails(): ?array {
        return $this->accountantEmails;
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
     * @return OrganizationPatchResponse_address|null
    */
    public function getAddress(): ?OrganizationPatchResponse_address {
        return $this->address;
    }

    /**
     * Gets the backgroundImage property value. The backgroundImage property
     * @return OrganizationPatchResponse_backgroundImage|null
    */
    public function getBackgroundImage(): ?OrganizationPatchResponse_backgroundImage {
        return $this->backgroundImage;
    }

    /**
     * Gets the bic property value. The bic property
     * @return OrganizationPatchResponse_bic|null
    */
    public function getBic(): ?OrganizationPatchResponse_bic {
        return $this->bic;
    }

    /**
     * Gets the city property value. The city property
     * @return OrganizationPatchResponse_city|null
    */
    public function getCity(): ?OrganizationPatchResponse_city {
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
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the email property value. The email property
     * @return OrganizationPatchResponse_email|null
    */
    public function getEmail(): ?OrganizationPatchResponse_email {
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
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([OrganizationPatchResponse_address::class, 'createFromDiscriminatorValue'])),
            'backgroundImage' => fn(ParseNode $n) => $o->setBackgroundImage($n->getObjectValue([OrganizationPatchResponse_backgroundImage::class, 'createFromDiscriminatorValue'])),
            'bic' => fn(ParseNode $n) => $o->setBic($n->getObjectValue([OrganizationPatchResponse_bic::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getObjectValue([OrganizationPatchResponse_city::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([OrganizationPatchResponse_email::class, 'createFromDiscriminatorValue'])),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getObjectValue([OrganizationPatchResponse_iban::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'legalForm' => fn(ParseNode $n) => $o->setLegalForm($n->getObjectValue([OrganizationPatchResponse_legalForm::class, 'createFromDiscriminatorValue'])),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getObjectValue([OrganizationPatchResponse_legalName::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'logo' => fn(ParseNode $n) => $o->setLogo($n->getObjectValue([OrganizationPatchResponse_logo::class, 'createFromDiscriminatorValue'])),
            'maintenanceMode' => fn(ParseNode $n) => $o->setMaintenanceMode($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([OrganizationPatchResponse_phone::class, 'createFromDiscriminatorValue'])),
            'supportEmail' => fn(ParseNode $n) => $o->setSupportEmail($n->getObjectValue([OrganizationPatchResponse_supportEmail::class, 'createFromDiscriminatorValue'])),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getObjectValue([OrganizationPatchResponse_vatNumber::class, 'createFromDiscriminatorValue'])),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getObjectValue([OrganizationPatchResponse_website::class, 'createFromDiscriminatorValue'])),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getObjectValue([OrganizationPatchResponse_zipCode::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return OrganizationPatchResponse_iban|null
    */
    public function getIban(): ?OrganizationPatchResponse_iban {
        return $this->iban;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the legalForm property value. The legalForm property
     * @return OrganizationPatchResponse_legalForm|null
    */
    public function getLegalForm(): ?OrganizationPatchResponse_legalForm {
        return $this->legalForm;
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return OrganizationPatchResponse_legalName|null
    */
    public function getLegalName(): ?OrganizationPatchResponse_legalName {
        return $this->legalName;
    }

    /**
     * Gets the locale property value. The locale property
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the logo property value. The logo property
     * @return OrganizationPatchResponse_logo|null
    */
    public function getLogo(): ?OrganizationPatchResponse_logo {
        return $this->logo;
    }

    /**
     * Gets the maintenanceMode property value. The maintenanceMode property
     * @return bool|null
    */
    public function getMaintenanceMode(): ?bool {
        return $this->maintenanceMode;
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
     * @return OrganizationPatchResponse_phone|null
    */
    public function getPhone(): ?OrganizationPatchResponse_phone {
        return $this->phone;
    }

    /**
     * Gets the supportEmail property value. The supportEmail property
     * @return OrganizationPatchResponse_supportEmail|null
    */
    public function getSupportEmail(): ?OrganizationPatchResponse_supportEmail {
        return $this->supportEmail;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return OrganizationPatchResponse_vatNumber|null
    */
    public function getVatNumber(): ?OrganizationPatchResponse_vatNumber {
        return $this->vatNumber;
    }

    /**
     * Gets the website property value. The website property
     * @return OrganizationPatchResponse_website|null
    */
    public function getWebsite(): ?OrganizationPatchResponse_website {
        return $this->website;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return OrganizationPatchResponse_zipCode|null
    */
    public function getZipCode(): ?OrganizationPatchResponse_zipCode {
        return $this->zipCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('accountantEmails', $this->getAccountantEmails());
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeObjectValue('backgroundImage', $this->getBackgroundImage());
        $writer->writeObjectValue('bic', $this->getBic());
        $writer->writeObjectValue('city', $this->getCity());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeObjectValue('iban', $this->getIban());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('legalForm', $this->getLegalForm());
        $writer->writeObjectValue('legalName', $this->getLegalName());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeObjectValue('logo', $this->getLogo());
        $writer->writeBooleanValue('maintenanceMode', $this->getMaintenanceMode());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('phone', $this->getPhone());
        $writer->writeObjectValue('supportEmail', $this->getSupportEmail());
        $writer->writeObjectValue('vatNumber', $this->getVatNumber());
        $writer->writeObjectValue('website', $this->getWebsite());
        $writer->writeObjectValue('zipCode', $this->getZipCode());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountantEmails property value. The accountantEmails property
     * @param array<string>|null $value Value to set for the accountantEmails property.
    */
    public function setAccountantEmails(?array $value): void {
        $this->accountantEmails = $value;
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
     * @param OrganizationPatchResponse_address|null $value Value to set for the address property.
    */
    public function setAddress(?OrganizationPatchResponse_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the backgroundImage property value. The backgroundImage property
     * @param OrganizationPatchResponse_backgroundImage|null $value Value to set for the backgroundImage property.
    */
    public function setBackgroundImage(?OrganizationPatchResponse_backgroundImage $value): void {
        $this->backgroundImage = $value;
    }

    /**
     * Sets the bic property value. The bic property
     * @param OrganizationPatchResponse_bic|null $value Value to set for the bic property.
    */
    public function setBic(?OrganizationPatchResponse_bic $value): void {
        $this->bic = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param OrganizationPatchResponse_city|null $value Value to set for the city property.
    */
    public function setCity(?OrganizationPatchResponse_city $value): void {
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
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the email property value. The email property
     * @param OrganizationPatchResponse_email|null $value Value to set for the email property.
    */
    public function setEmail(?OrganizationPatchResponse_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param OrganizationPatchResponse_iban|null $value Value to set for the iban property.
    */
    public function setIban(?OrganizationPatchResponse_iban $value): void {
        $this->iban = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the legalForm property value. The legalForm property
     * @param OrganizationPatchResponse_legalForm|null $value Value to set for the legalForm property.
    */
    public function setLegalForm(?OrganizationPatchResponse_legalForm $value): void {
        $this->legalForm = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param OrganizationPatchResponse_legalName|null $value Value to set for the legalName property.
    */
    public function setLegalName(?OrganizationPatchResponse_legalName $value): void {
        $this->legalName = $value;
    }

    /**
     * Sets the locale property value. The locale property
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the logo property value. The logo property
     * @param OrganizationPatchResponse_logo|null $value Value to set for the logo property.
    */
    public function setLogo(?OrganizationPatchResponse_logo $value): void {
        $this->logo = $value;
    }

    /**
     * Sets the maintenanceMode property value. The maintenanceMode property
     * @param bool|null $value Value to set for the maintenanceMode property.
    */
    public function setMaintenanceMode(?bool $value): void {
        $this->maintenanceMode = $value;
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
     * @param OrganizationPatchResponse_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?OrganizationPatchResponse_phone $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the supportEmail property value. The supportEmail property
     * @param OrganizationPatchResponse_supportEmail|null $value Value to set for the supportEmail property.
    */
    public function setSupportEmail(?OrganizationPatchResponse_supportEmail $value): void {
        $this->supportEmail = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param OrganizationPatchResponse_vatNumber|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?OrganizationPatchResponse_vatNumber $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param OrganizationPatchResponse_website|null $value Value to set for the website property.
    */
    public function setWebsite(?OrganizationPatchResponse_website $value): void {
        $this->website = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param OrganizationPatchResponse_zipCode|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?OrganizationPatchResponse_zipCode $value): void {
        $this->zipCode = $value;
    }

}
