<?php

namespace Tillor\Generated\Orgs\Item\Organization\Memberships;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Only in the response when the request has `include=organization`.
*/
class MembershipsGetResponse_items_organization implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string>|null $accountantEmails The accountantEmails property
    */
    private ?array $accountantEmails = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $address The address property
    */
    private ?string $address = null;
    
    /**
     * @var bool|null $autoAssignToOrganization The autoAssignToOrganization property
    */
    private ?bool $autoAssignToOrganization = null;
    
    /**
     * @var string|null $backgroundImage The backgroundImage property
    */
    private ?string $backgroundImage = null;
    
    /**
     * @var string|null $bic The bic property
    */
    private ?string $bic = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $email The email property
    */
    private ?string $email = null;
    
    /**
     * @var string|null $iban The iban property
    */
    private ?string $iban = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDemo The isDemo property
    */
    private ?bool $isDemo = null;
    
    /**
     * @var string|null $legalForm The legalForm property
    */
    private ?string $legalForm = null;
    
    /**
     * @var string|null $legalName The legalName property
    */
    private ?string $legalName = null;
    
    /**
     * @var string|null $locale The locale property
    */
    private ?string $locale = null;
    
    /**
     * @var string|null $logo The logo property
    */
    private ?string $logo = null;
    
    /**
     * @var bool|null $maintenanceMode The maintenanceMode property
    */
    private ?bool $maintenanceMode = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $supportEmail The supportEmail property
    */
    private ?string $supportEmail = null;
    
    /**
     * @var array<string>|null $tenantIds The tenantIds property
    */
    private ?array $tenantIds = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $vatNumber The vatNumber property
    */
    private ?string $vatNumber = null;
    
    /**
     * @var string|null $website The website property
    */
    private ?string $website = null;
    
    /**
     * @var string|null $zipCode The zipCode property
    */
    private ?string $zipCode = null;
    
    /**
     * Instantiates a new MembershipsGetResponse_items_organization and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return MembershipsGetResponse_items_organization
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): MembershipsGetResponse_items_organization {
        return new MembershipsGetResponse_items_organization();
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
     * @return string|null
    */
    public function getAddress(): ?string {
        return $this->address;
    }

    /**
     * Gets the autoAssignToOrganization property value. The autoAssignToOrganization property
     * @return bool|null
    */
    public function getAutoAssignToOrganization(): ?bool {
        return $this->autoAssignToOrganization;
    }

    /**
     * Gets the backgroundImage property value. The backgroundImage property
     * @return string|null
    */
    public function getBackgroundImage(): ?string {
        return $this->backgroundImage;
    }

    /**
     * Gets the bic property value. The bic property
     * @return string|null
    */
    public function getBic(): ?string {
        return $this->bic;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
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
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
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
            'accountantEmails' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAccountantEmails($val);
            },
            'address' => fn(ParseNode $n) => $o->setAddress($n->getStringValue()),
            'autoAssignToOrganization' => fn(ParseNode $n) => $o->setAutoAssignToOrganization($n->getBooleanValue()),
            'backgroundImage' => fn(ParseNode $n) => $o->setBackgroundImage($n->getStringValue()),
            'bic' => fn(ParseNode $n) => $o->setBic($n->getStringValue()),
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'iban' => fn(ParseNode $n) => $o->setIban($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDemo' => fn(ParseNode $n) => $o->setIsDemo($n->getBooleanValue()),
            'legalForm' => fn(ParseNode $n) => $o->setLegalForm($n->getStringValue()),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'logo' => fn(ParseNode $n) => $o->setLogo($n->getStringValue()),
            'maintenanceMode' => fn(ParseNode $n) => $o->setMaintenanceMode($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'supportEmail' => fn(ParseNode $n) => $o->setSupportEmail($n->getStringValue()),
            'tenantIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTenantIds($val);
            },
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'vatNumber' => fn(ParseNode $n) => $o->setVatNumber($n->getStringValue()),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getStringValue()),
            'zipCode' => fn(ParseNode $n) => $o->setZipCode($n->getStringValue()),
        ];
    }

    /**
     * Gets the iban property value. The iban property
     * @return string|null
    */
    public function getIban(): ?string {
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
     * Gets the isDemo property value. The isDemo property
     * @return bool|null
    */
    public function getIsDemo(): ?bool {
        return $this->isDemo;
    }

    /**
     * Gets the legalForm property value. The legalForm property
     * @return string|null
    */
    public function getLegalForm(): ?string {
        return $this->legalForm;
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return string|null
    */
    public function getLegalName(): ?string {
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
     * @return string|null
    */
    public function getLogo(): ?string {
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
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the supportEmail property value. The supportEmail property
     * @return string|null
    */
    public function getSupportEmail(): ?string {
        return $this->supportEmail;
    }

    /**
     * Gets the tenantIds property value. The tenantIds property
     * @return array<string>|null
    */
    public function getTenantIds(): ?array {
        return $this->tenantIds;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the vatNumber property value. The vatNumber property
     * @return string|null
    */
    public function getVatNumber(): ?string {
        return $this->vatNumber;
    }

    /**
     * Gets the website property value. The website property
     * @return string|null
    */
    public function getWebsite(): ?string {
        return $this->website;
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
        $writer->writeCollectionOfPrimitiveValues('accountantEmails', $this->getAccountantEmails());
        $writer->writeStringValue('address', $this->getAddress());
        $writer->writeBooleanValue('autoAssignToOrganization', $this->getAutoAssignToOrganization());
        $writer->writeStringValue('backgroundImage', $this->getBackgroundImage());
        $writer->writeStringValue('bic', $this->getBic());
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeStringValue('iban', $this->getIban());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDemo', $this->getIsDemo());
        $writer->writeStringValue('legalForm', $this->getLegalForm());
        $writer->writeStringValue('legalName', $this->getLegalName());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeStringValue('logo', $this->getLogo());
        $writer->writeBooleanValue('maintenanceMode', $this->getMaintenanceMode());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('supportEmail', $this->getSupportEmail());
        $writer->writeCollectionOfPrimitiveValues('tenantIds', $this->getTenantIds());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('vatNumber', $this->getVatNumber());
        $writer->writeStringValue('website', $this->getWebsite());
        $writer->writeStringValue('zipCode', $this->getZipCode());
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
     * @param string|null $value Value to set for the address property.
    */
    public function setAddress(?string $value): void {
        $this->address = $value;
    }

    /**
     * Sets the autoAssignToOrganization property value. The autoAssignToOrganization property
     * @param bool|null $value Value to set for the autoAssignToOrganization property.
    */
    public function setAutoAssignToOrganization(?bool $value): void {
        $this->autoAssignToOrganization = $value;
    }

    /**
     * Sets the backgroundImage property value. The backgroundImage property
     * @param string|null $value Value to set for the backgroundImage property.
    */
    public function setBackgroundImage(?string $value): void {
        $this->backgroundImage = $value;
    }

    /**
     * Sets the bic property value. The bic property
     * @param string|null $value Value to set for the bic property.
    */
    public function setBic(?string $value): void {
        $this->bic = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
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
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the iban property value. The iban property
     * @param string|null $value Value to set for the iban property.
    */
    public function setIban(?string $value): void {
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
     * Sets the isDemo property value. The isDemo property
     * @param bool|null $value Value to set for the isDemo property.
    */
    public function setIsDemo(?bool $value): void {
        $this->isDemo = $value;
    }

    /**
     * Sets the legalForm property value. The legalForm property
     * @param string|null $value Value to set for the legalForm property.
    */
    public function setLegalForm(?string $value): void {
        $this->legalForm = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param string|null $value Value to set for the legalName property.
    */
    public function setLegalName(?string $value): void {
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
     * @param string|null $value Value to set for the logo property.
    */
    public function setLogo(?string $value): void {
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
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the supportEmail property value. The supportEmail property
     * @param string|null $value Value to set for the supportEmail property.
    */
    public function setSupportEmail(?string $value): void {
        $this->supportEmail = $value;
    }

    /**
     * Sets the tenantIds property value. The tenantIds property
     * @param array<string>|null $value Value to set for the tenantIds property.
    */
    public function setTenantIds(?array $value): void {
        $this->tenantIds = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the vatNumber property value. The vatNumber property
     * @param string|null $value Value to set for the vatNumber property.
    */
    public function setVatNumber(?string $value): void {
        $this->vatNumber = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param string|null $value Value to set for the website property.
    */
    public function setWebsite(?string $value): void {
        $this->website = $value;
    }

    /**
     * Sets the zipCode property value. The zipCode property
     * @param string|null $value Value to set for the zipCode property.
    */
    public function setZipCode(?string $value): void {
        $this->zipCode = $value;
    }

}
