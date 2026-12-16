<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class WithKindPostResponse implements AdditionalDataHolder, Parsable 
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
     * @var WithKindPostResponse_address|null $address The address property
    */
    private ?WithKindPostResponse_address $address = null;
    
    /**
     * @var WithKindPostResponse_backgroundImage|null $backgroundImage The backgroundImage property
    */
    private ?WithKindPostResponse_backgroundImage $backgroundImage = null;
    
    /**
     * @var WithKindPostResponse_bic|null $bic The bic property
    */
    private ?WithKindPostResponse_bic $bic = null;
    
    /**
     * @var WithKindPostResponse_city|null $city The city property
    */
    private ?WithKindPostResponse_city $city = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var WithKindPostResponse_email|null $email The email property
    */
    private ?WithKindPostResponse_email $email = null;
    
    /**
     * @var WithKindPostResponse_iban|null $iban The iban property
    */
    private ?WithKindPostResponse_iban $iban = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var WithKindPostResponse_legalForm|null $legalForm The legalForm property
    */
    private ?WithKindPostResponse_legalForm $legalForm = null;
    
    /**
     * @var WithKindPostResponse_legalName|null $legalName The legalName property
    */
    private ?WithKindPostResponse_legalName $legalName = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var WithKindPostResponse_logo|null $logo The logo property
    */
    private ?WithKindPostResponse_logo $logo = null;
    
    /**
     * @var bool|null $maintenanceMode The maintenanceMode property
    */
    private ?bool $maintenanceMode = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var WithKindPostResponse_phone|null $phone The phone property
    */
    private ?WithKindPostResponse_phone $phone = null;
    
    /**
     * @var WithKindPostResponse_supportEmail|null $supportEmail The supportEmail property
    */
    private ?WithKindPostResponse_supportEmail $supportEmail = null;
    
    /**
     * @var WithKindPostResponse_vatNumber|null $vatNumber The vatNumber property
    */
    private ?WithKindPostResponse_vatNumber $vatNumber = null;
    
    /**
     * @var WithKindPostResponse_website|null $website The website property
    */
    private ?WithKindPostResponse_website $website = null;
    
    /**
     * @var WithKindPostResponse_zipCode|null $zipCode The zipCode property
    */
    private ?WithKindPostResponse_zipCode $zipCode = null;
    
    /**
     * Instantiates a new WithKindPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindPostResponse {
        return new WithKindPostResponse();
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
     * @return WithKindPostResponse_address|null
    */
    public function getAddress(): ?WithKindPostResponse_address {
        return $this->address;
    }

    /**
     * Gets the backgroundImage property value. The backgroundImage property
     * @return WithKindPostResponse_backgroundImage|null
    */
    public function getBackgroundImage(): ?WithKindPostResponse_backgroundImage {
        return $this->backgroundImage;
    }

    /**
     * Gets the bic property value. The bic property
     * @return WithKindPostResponse_bic|null
    */
    public function getBic(): ?WithKindPostResponse_bic {
        return $this->bic;
    }

    /**
     * Gets the city property value. The city property
     * @return WithKindPostResponse_city|null
    */
    public function getCity(): ?WithKindPostResponse_city {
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
     * @return WithKindPostResponse_email|null
    */
    public function getEmail(): ?WithKindPostResponse_email {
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
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([WithKindPostResponse_address::class, 'createFromDiscriminatorValue'])),
            'backgroundImage' => fn(ParseNode $n) => $o->setBackgroundImage($n->getObjectValue([WithKindPostResponse_backgroundImage::class, 'createFromDiscriminatorValue'])),
            'bic' => fn(ParseNode $n) => $o->setBic($n->getObjectValue([WithKindPostResponse_bic::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getObjectValue([WithKindPostResponse_city::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([WithKindPostResponse_email::class, 'createFromDiscriminatorValue'])),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getObjectValue([WithKindPostResponse_iban::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'legalForm' => fn(ParseNode $n) => $o->setLegalForm($n->getObjectValue([WithKindPostResponse_legalForm::class, 'createFromDiscriminatorValue'])),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getObjectValue([WithKindPostResponse_legalName::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'logo' => fn(ParseNode $n) => $o->setLogo($n->getObjectValue([WithKindPostResponse_logo::class, 'createFromDiscriminatorValue'])),
            'maintenanceMode' => fn(ParseNode $n) => $o->setMaintenanceMode($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([WithKindPostResponse_phone::class, 'createFromDiscriminatorValue'])),
            'supportEmail' => fn(ParseNode $n) => $o->setSupportEmail($n->getObjectValue([WithKindPostResponse_supportEmail::class, 'createFromDiscriminatorValue'])),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getObjectValue([WithKindPostResponse_vatNumber::class, 'createFromDiscriminatorValue'])),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getObjectValue([WithKindPostResponse_website::class, 'createFromDiscriminatorValue'])),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getObjectValue([WithKindPostResponse_zipCode::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return WithKindPostResponse_iban|null
    */
    public function getIban(): ?WithKindPostResponse_iban {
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
     * @return WithKindPostResponse_legalForm|null
    */
    public function getLegalForm(): ?WithKindPostResponse_legalForm {
        return $this->legalForm;
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return WithKindPostResponse_legalName|null
    */
    public function getLegalName(): ?WithKindPostResponse_legalName {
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
     * @return WithKindPostResponse_logo|null
    */
    public function getLogo(): ?WithKindPostResponse_logo {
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
     * @return WithKindPostResponse_phone|null
    */
    public function getPhone(): ?WithKindPostResponse_phone {
        return $this->phone;
    }

    /**
     * Gets the supportEmail property value. The supportEmail property
     * @return WithKindPostResponse_supportEmail|null
    */
    public function getSupportEmail(): ?WithKindPostResponse_supportEmail {
        return $this->supportEmail;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return WithKindPostResponse_vatNumber|null
    */
    public function getVatNumber(): ?WithKindPostResponse_vatNumber {
        return $this->vatNumber;
    }

    /**
     * Gets the website property value. The website property
     * @return WithKindPostResponse_website|null
    */
    public function getWebsite(): ?WithKindPostResponse_website {
        return $this->website;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return WithKindPostResponse_zipCode|null
    */
    public function getZipCode(): ?WithKindPostResponse_zipCode {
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
     * @param WithKindPostResponse_address|null $value Value to set for the address property.
    */
    public function setAddress(?WithKindPostResponse_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the backgroundImage property value. The backgroundImage property
     * @param WithKindPostResponse_backgroundImage|null $value Value to set for the backgroundImage property.
    */
    public function setBackgroundImage(?WithKindPostResponse_backgroundImage $value): void {
        $this->backgroundImage = $value;
    }

    /**
     * Sets the bic property value. The bic property
     * @param WithKindPostResponse_bic|null $value Value to set for the bic property.
    */
    public function setBic(?WithKindPostResponse_bic $value): void {
        $this->bic = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param WithKindPostResponse_city|null $value Value to set for the city property.
    */
    public function setCity(?WithKindPostResponse_city $value): void {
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
     * @param WithKindPostResponse_email|null $value Value to set for the email property.
    */
    public function setEmail(?WithKindPostResponse_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param WithKindPostResponse_iban|null $value Value to set for the iban property.
    */
    public function setIban(?WithKindPostResponse_iban $value): void {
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
     * @param WithKindPostResponse_legalForm|null $value Value to set for the legalForm property.
    */
    public function setLegalForm(?WithKindPostResponse_legalForm $value): void {
        $this->legalForm = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param WithKindPostResponse_legalName|null $value Value to set for the legalName property.
    */
    public function setLegalName(?WithKindPostResponse_legalName $value): void {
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
     * @param WithKindPostResponse_logo|null $value Value to set for the logo property.
    */
    public function setLogo(?WithKindPostResponse_logo $value): void {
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
     * @param WithKindPostResponse_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?WithKindPostResponse_phone $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the supportEmail property value. The supportEmail property
     * @param WithKindPostResponse_supportEmail|null $value Value to set for the supportEmail property.
    */
    public function setSupportEmail(?WithKindPostResponse_supportEmail $value): void {
        $this->supportEmail = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param WithKindPostResponse_vatNumber|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?WithKindPostResponse_vatNumber $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param WithKindPostResponse_website|null $value Value to set for the website property.
    */
    public function setWebsite(?WithKindPostResponse_website $value): void {
        $this->website = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param WithKindPostResponse_zipCode|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?WithKindPostResponse_zipCode $value): void {
        $this->zipCode = $value;
    }

}
