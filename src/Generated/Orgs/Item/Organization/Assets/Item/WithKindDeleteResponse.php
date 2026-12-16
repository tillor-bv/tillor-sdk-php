<?php

namespace Tillor\Generated\Orgs\Item\Organization\Assets\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class WithKindDeleteResponse implements AdditionalDataHolder, Parsable 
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
     * @var WithKindDeleteResponse_address|null $address The address property
    */
    private ?WithKindDeleteResponse_address $address = null;
    
    /**
     * @var WithKindDeleteResponse_backgroundImage|null $backgroundImage The backgroundImage property
    */
    private ?WithKindDeleteResponse_backgroundImage $backgroundImage = null;
    
    /**
     * @var WithKindDeleteResponse_bic|null $bic The bic property
    */
    private ?WithKindDeleteResponse_bic $bic = null;
    
    /**
     * @var WithKindDeleteResponse_city|null $city The city property
    */
    private ?WithKindDeleteResponse_city $city = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var WithKindDeleteResponse_email|null $email The email property
    */
    private ?WithKindDeleteResponse_email $email = null;
    
    /**
     * @var WithKindDeleteResponse_iban|null $iban The iban property
    */
    private ?WithKindDeleteResponse_iban $iban = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var WithKindDeleteResponse_legalForm|null $legalForm The legalForm property
    */
    private ?WithKindDeleteResponse_legalForm $legalForm = null;
    
    /**
     * @var WithKindDeleteResponse_legalName|null $legalName The legalName property
    */
    private ?WithKindDeleteResponse_legalName $legalName = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var WithKindDeleteResponse_logo|null $logo The logo property
    */
    private ?WithKindDeleteResponse_logo $logo = null;
    
    /**
     * @var bool|null $maintenanceMode The maintenanceMode property
    */
    private ?bool $maintenanceMode = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var WithKindDeleteResponse_phone|null $phone The phone property
    */
    private ?WithKindDeleteResponse_phone $phone = null;
    
    /**
     * @var WithKindDeleteResponse_supportEmail|null $supportEmail The supportEmail property
    */
    private ?WithKindDeleteResponse_supportEmail $supportEmail = null;
    
    /**
     * @var WithKindDeleteResponse_vatNumber|null $vatNumber The vatNumber property
    */
    private ?WithKindDeleteResponse_vatNumber $vatNumber = null;
    
    /**
     * @var WithKindDeleteResponse_website|null $website The website property
    */
    private ?WithKindDeleteResponse_website $website = null;
    
    /**
     * @var WithKindDeleteResponse_zipCode|null $zipCode The zipCode property
    */
    private ?WithKindDeleteResponse_zipCode $zipCode = null;
    
    /**
     * Instantiates a new WithKindDeleteResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WithKindDeleteResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WithKindDeleteResponse {
        return new WithKindDeleteResponse();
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
     * @return WithKindDeleteResponse_address|null
    */
    public function getAddress(): ?WithKindDeleteResponse_address {
        return $this->address;
    }

    /**
     * Gets the backgroundImage property value. The backgroundImage property
     * @return WithKindDeleteResponse_backgroundImage|null
    */
    public function getBackgroundImage(): ?WithKindDeleteResponse_backgroundImage {
        return $this->backgroundImage;
    }

    /**
     * Gets the bic property value. The bic property
     * @return WithKindDeleteResponse_bic|null
    */
    public function getBic(): ?WithKindDeleteResponse_bic {
        return $this->bic;
    }

    /**
     * Gets the city property value. The city property
     * @return WithKindDeleteResponse_city|null
    */
    public function getCity(): ?WithKindDeleteResponse_city {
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
     * @return WithKindDeleteResponse_email|null
    */
    public function getEmail(): ?WithKindDeleteResponse_email {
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
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([WithKindDeleteResponse_address::class, 'createFromDiscriminatorValue'])),
            'backgroundImage' => fn(ParseNode $n) => $o->setBackgroundImage($n->getObjectValue([WithKindDeleteResponse_backgroundImage::class, 'createFromDiscriminatorValue'])),
            'bic' => fn(ParseNode $n) => $o->setBic($n->getObjectValue([WithKindDeleteResponse_bic::class, 'createFromDiscriminatorValue'])),
            'city' => fn(ParseNode $n) => $o->setCity($n->getObjectValue([WithKindDeleteResponse_city::class, 'createFromDiscriminatorValue'])),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([WithKindDeleteResponse_email::class, 'createFromDiscriminatorValue'])),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getObjectValue([WithKindDeleteResponse_iban::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'legalForm' => fn(ParseNode $n) => $o->setLegalForm($n->getObjectValue([WithKindDeleteResponse_legalForm::class, 'createFromDiscriminatorValue'])),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getObjectValue([WithKindDeleteResponse_legalName::class, 'createFromDiscriminatorValue'])),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'logo' => fn(ParseNode $n) => $o->setLogo($n->getObjectValue([WithKindDeleteResponse_logo::class, 'createFromDiscriminatorValue'])),
            'maintenanceMode' => fn(ParseNode $n) => $o->setMaintenanceMode($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getObjectValue([WithKindDeleteResponse_phone::class, 'createFromDiscriminatorValue'])),
            'supportEmail' => fn(ParseNode $n) => $o->setSupportEmail($n->getObjectValue([WithKindDeleteResponse_supportEmail::class, 'createFromDiscriminatorValue'])),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getObjectValue([WithKindDeleteResponse_vatNumber::class, 'createFromDiscriminatorValue'])),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getObjectValue([WithKindDeleteResponse_website::class, 'createFromDiscriminatorValue'])),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getObjectValue([WithKindDeleteResponse_zipCode::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return WithKindDeleteResponse_iban|null
    */
    public function getIban(): ?WithKindDeleteResponse_iban {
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
     * @return WithKindDeleteResponse_legalForm|null
    */
    public function getLegalForm(): ?WithKindDeleteResponse_legalForm {
        return $this->legalForm;
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return WithKindDeleteResponse_legalName|null
    */
    public function getLegalName(): ?WithKindDeleteResponse_legalName {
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
     * @return WithKindDeleteResponse_logo|null
    */
    public function getLogo(): ?WithKindDeleteResponse_logo {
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
     * @return WithKindDeleteResponse_phone|null
    */
    public function getPhone(): ?WithKindDeleteResponse_phone {
        return $this->phone;
    }

    /**
     * Gets the supportEmail property value. The supportEmail property
     * @return WithKindDeleteResponse_supportEmail|null
    */
    public function getSupportEmail(): ?WithKindDeleteResponse_supportEmail {
        return $this->supportEmail;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return WithKindDeleteResponse_vatNumber|null
    */
    public function getVatNumber(): ?WithKindDeleteResponse_vatNumber {
        return $this->vatNumber;
    }

    /**
     * Gets the website property value. The website property
     * @return WithKindDeleteResponse_website|null
    */
    public function getWebsite(): ?WithKindDeleteResponse_website {
        return $this->website;
    }

    /**
     * Gets the zipCode property value. The zipCode property
     * @return WithKindDeleteResponse_zipCode|null
    */
    public function getZipCode(): ?WithKindDeleteResponse_zipCode {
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
     * @param WithKindDeleteResponse_address|null $value Value to set for the address property.
    */
    public function setAddress(?WithKindDeleteResponse_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the backgroundImage property value. The backgroundImage property
     * @param WithKindDeleteResponse_backgroundImage|null $value Value to set for the backgroundImage property.
    */
    public function setBackgroundImage(?WithKindDeleteResponse_backgroundImage $value): void {
        $this->backgroundImage = $value;
    }

    /**
     * Sets the bic property value. The bic property
     * @param WithKindDeleteResponse_bic|null $value Value to set for the bic property.
    */
    public function setBic(?WithKindDeleteResponse_bic $value): void {
        $this->bic = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param WithKindDeleteResponse_city|null $value Value to set for the city property.
    */
    public function setCity(?WithKindDeleteResponse_city $value): void {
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
     * @param WithKindDeleteResponse_email|null $value Value to set for the email property.
    */
    public function setEmail(?WithKindDeleteResponse_email $value): void {
        $this->email = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param WithKindDeleteResponse_iban|null $value Value to set for the iban property.
    */
    public function setIban(?WithKindDeleteResponse_iban $value): void {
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
     * @param WithKindDeleteResponse_legalForm|null $value Value to set for the legalForm property.
    */
    public function setLegalForm(?WithKindDeleteResponse_legalForm $value): void {
        $this->legalForm = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param WithKindDeleteResponse_legalName|null $value Value to set for the legalName property.
    */
    public function setLegalName(?WithKindDeleteResponse_legalName $value): void {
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
     * @param WithKindDeleteResponse_logo|null $value Value to set for the logo property.
    */
    public function setLogo(?WithKindDeleteResponse_logo $value): void {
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
     * @param WithKindDeleteResponse_phone|null $value Value to set for the phone property.
    */
    public function setPhone(?WithKindDeleteResponse_phone $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the supportEmail property value. The supportEmail property
     * @param WithKindDeleteResponse_supportEmail|null $value Value to set for the supportEmail property.
    */
    public function setSupportEmail(?WithKindDeleteResponse_supportEmail $value): void {
        $this->supportEmail = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param WithKindDeleteResponse_vatNumber|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?WithKindDeleteResponse_vatNumber $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param WithKindDeleteResponse_website|null $value Value to set for the website property.
    */
    public function setWebsite(?WithKindDeleteResponse_website $value): void {
        $this->website = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param WithKindDeleteResponse_zipCode|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?WithKindDeleteResponse_zipCode $value): void {
        $this->zipCode = $value;
    }

}
