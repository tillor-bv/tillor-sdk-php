<?php

namespace Tillor\Generated\Orgs\Item\Reservations\Item;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PutRequestBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $allowOnlinePayments The allowOnlinePayments property
    */
    private ?bool $allowOnlinePayments = null;
    
    /**
     * @var DateTime|null $checkIn The checkIn property
    */
    private ?DateTime $checkIn = null;
    
    /**
     * @var PutRequestBody_checkOut|null $checkOut The checkOut property
    */
    private ?PutRequestBody_checkOut $checkOut = null;
    
    /**
     * @var PutRequestBody_customer|null $customer The customer property
    */
    private ?PutRequestBody_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var PutRequestBody_customFields|null $customFields The customFields property
    */
    private ?PutRequestBody_customFields $customFields = null;
    
    /**
     * @var array<PutRequestBody_guestSegments>|null $guestSegments The guestSegments property
    */
    private ?array $guestSegments = null;
    
    /**
     * @var array<string>|null $licensePlates The licensePlates property
    */
    private ?array $licensePlates = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var float|null $numberOfAdults The numberOfAdults property
    */
    private ?float $numberOfAdults = null;
    
    /**
     * @var float|null $numberOfAnimals The numberOfAnimals property
    */
    private ?float $numberOfAnimals = null;
    
    /**
     * @var float|null $numberOfChildren The numberOfChildren property
    */
    private ?float $numberOfChildren = null;
    
    /**
     * @var float|null $numberOfToddlers The numberOfToddlers property
    */
    private ?float $numberOfToddlers = null;
    
    /**
     * @var string|null $preferredTerrainId The preferredTerrainId property
    */
    private ?string $preferredTerrainId = null;
    
    /**
     * @var bool|null $sendConfirmationEmails The sendConfirmationEmails property
    */
    private ?bool $sendConfirmationEmails = null;
    
    /**
     * Instantiates a new PutRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAllowOnlinePayments(true);
        $this->setSendConfirmationEmails(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PutRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PutRequestBody {
        return new PutRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowOnlinePayments property value. The allowOnlinePayments property
     * @return bool|null
    */
    public function getAllowOnlinePayments(): ?bool {
        return $this->allowOnlinePayments;
    }

    /**
     * Gets the checkIn property value. The checkIn property
     * @return DateTime|null
    */
    public function getCheckIn(): ?DateTime {
        return $this->checkIn;
    }

    /**
     * Gets the checkOut property value. The checkOut property
     * @return PutRequestBody_checkOut|null
    */
    public function getCheckOut(): ?PutRequestBody_checkOut {
        return $this->checkOut;
    }

    /**
     * Gets the customer property value. The customer property
     * @return PutRequestBody_customer|null
    */
    public function getCustomer(): ?PutRequestBody_customer {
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
     * Gets the customFields property value. The customFields property
     * @return PutRequestBody_customFields|null
    */
    public function getCustomFields(): ?PutRequestBody_customFields {
        return $this->customFields;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowOnlinePayments' => fn(ParseNode $n) => $o->setAllowOnlinePayments($n->getBooleanValue()),
            'checkIn' => fn(ParseNode $n) => $o->setCheckIn($n->getDateTimeValue()),
            'checkOut' => fn(ParseNode $n) => $o->setCheckOut($n->getObjectValue([PutRequestBody_checkOut::class, 'createFromDiscriminatorValue'])),
            'customFields' => fn(ParseNode $n) => $o->setCustomFields($n->getObjectValue([PutRequestBody_customFields::class, 'createFromDiscriminatorValue'])),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([PutRequestBody_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'guestSegments' => fn(ParseNode $n) => $o->setGuestSegments($n->getCollectionOfObjectValues([PutRequestBody_guestSegments::class, 'createFromDiscriminatorValue'])),
            'licensePlates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLicensePlates($val);
            },
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'numberOfAdults' => fn(ParseNode $n) => $o->setNumberOfAdults($n->getFloatValue()),
            'numberOfAnimals' => fn(ParseNode $n) => $o->setNumberOfAnimals($n->getFloatValue()),
            'numberOfChildren' => fn(ParseNode $n) => $o->setNumberOfChildren($n->getFloatValue()),
            'numberOfToddlers' => fn(ParseNode $n) => $o->setNumberOfToddlers($n->getFloatValue()),
            'preferredTerrainId' => fn(ParseNode $n) => $o->setPreferredTerrainId($n->getStringValue()),
            'sendConfirmationEmails' => fn(ParseNode $n) => $o->setSendConfirmationEmails($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the guestSegments property value. The guestSegments property
     * @return array<PutRequestBody_guestSegments>|null
    */
    public function getGuestSegments(): ?array {
        return $this->guestSegments;
    }

    /**
     * Gets the licensePlates property value. The licensePlates property
     * @return array<string>|null
    */
    public function getLicensePlates(): ?array {
        return $this->licensePlates;
    }

    /**
     * Gets the note property value. The note property
     * @return string|null
    */
    public function getNote(): ?string {
        return $this->note;
    }

    /**
     * Gets the numberOfAdults property value. The numberOfAdults property
     * @return float|null
    */
    public function getNumberOfAdults(): ?float {
        return $this->numberOfAdults;
    }

    /**
     * Gets the numberOfAnimals property value. The numberOfAnimals property
     * @return float|null
    */
    public function getNumberOfAnimals(): ?float {
        return $this->numberOfAnimals;
    }

    /**
     * Gets the numberOfChildren property value. The numberOfChildren property
     * @return float|null
    */
    public function getNumberOfChildren(): ?float {
        return $this->numberOfChildren;
    }

    /**
     * Gets the numberOfToddlers property value. The numberOfToddlers property
     * @return float|null
    */
    public function getNumberOfToddlers(): ?float {
        return $this->numberOfToddlers;
    }

    /**
     * Gets the preferredTerrainId property value. The preferredTerrainId property
     * @return string|null
    */
    public function getPreferredTerrainId(): ?string {
        return $this->preferredTerrainId;
    }

    /**
     * Gets the sendConfirmationEmails property value. The sendConfirmationEmails property
     * @return bool|null
    */
    public function getSendConfirmationEmails(): ?bool {
        return $this->sendConfirmationEmails;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('allowOnlinePayments', $this->getAllowOnlinePayments());
        $writer->writeDateTimeValue('checkIn', $this->getCheckIn());
        $writer->writeObjectValue('checkOut', $this->getCheckOut());
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('customFields', $this->getCustomFields());
        $writer->writeCollectionOfObjectValues('guestSegments', $this->getGuestSegments());
        $writer->writeCollectionOfPrimitiveValues('licensePlates', $this->getLicensePlates());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeFloatValue('numberOfAdults', $this->getNumberOfAdults());
        $writer->writeFloatValue('numberOfAnimals', $this->getNumberOfAnimals());
        $writer->writeFloatValue('numberOfChildren', $this->getNumberOfChildren());
        $writer->writeFloatValue('numberOfToddlers', $this->getNumberOfToddlers());
        $writer->writeStringValue('preferredTerrainId', $this->getPreferredTerrainId());
        $writer->writeBooleanValue('sendConfirmationEmails', $this->getSendConfirmationEmails());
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
     * Sets the allowOnlinePayments property value. The allowOnlinePayments property
     * @param bool|null $value Value to set for the allowOnlinePayments property.
    */
    public function setAllowOnlinePayments(?bool $value): void {
        $this->allowOnlinePayments = $value;
    }

    /**
     * Sets the checkIn property value. The checkIn property
     * @param DateTime|null $value Value to set for the checkIn property.
    */
    public function setCheckIn(?DateTime $value): void {
        $this->checkIn = $value;
    }

    /**
     * Sets the checkOut property value. The checkOut property
     * @param PutRequestBody_checkOut|null $value Value to set for the checkOut property.
    */
    public function setCheckOut(?PutRequestBody_checkOut $value): void {
        $this->checkOut = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param PutRequestBody_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?PutRequestBody_customer $value): void {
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
     * Sets the customFields property value. The customFields property
     * @param PutRequestBody_customFields|null $value Value to set for the customFields property.
    */
    public function setCustomFields(?PutRequestBody_customFields $value): void {
        $this->customFields = $value;
    }

    /**
     * Sets the guestSegments property value. The guestSegments property
     * @param array<PutRequestBody_guestSegments>|null $value Value to set for the guestSegments property.
    */
    public function setGuestSegments(?array $value): void {
        $this->guestSegments = $value;
    }

    /**
     * Sets the licensePlates property value. The licensePlates property
     * @param array<string>|null $value Value to set for the licensePlates property.
    */
    public function setLicensePlates(?array $value): void {
        $this->licensePlates = $value;
    }

    /**
     * Sets the note property value. The note property
     * @param string|null $value Value to set for the note property.
    */
    public function setNote(?string $value): void {
        $this->note = $value;
    }

    /**
     * Sets the numberOfAdults property value. The numberOfAdults property
     * @param float|null $value Value to set for the numberOfAdults property.
    */
    public function setNumberOfAdults(?float $value): void {
        $this->numberOfAdults = $value;
    }

    /**
     * Sets the numberOfAnimals property value. The numberOfAnimals property
     * @param float|null $value Value to set for the numberOfAnimals property.
    */
    public function setNumberOfAnimals(?float $value): void {
        $this->numberOfAnimals = $value;
    }

    /**
     * Sets the numberOfChildren property value. The numberOfChildren property
     * @param float|null $value Value to set for the numberOfChildren property.
    */
    public function setNumberOfChildren(?float $value): void {
        $this->numberOfChildren = $value;
    }

    /**
     * Sets the numberOfToddlers property value. The numberOfToddlers property
     * @param float|null $value Value to set for the numberOfToddlers property.
    */
    public function setNumberOfToddlers(?float $value): void {
        $this->numberOfToddlers = $value;
    }

    /**
     * Sets the preferredTerrainId property value. The preferredTerrainId property
     * @param string|null $value Value to set for the preferredTerrainId property.
    */
    public function setPreferredTerrainId(?string $value): void {
        $this->preferredTerrainId = $value;
    }

    /**
     * Sets the sendConfirmationEmails property value. The sendConfirmationEmails property
     * @param bool|null $value Value to set for the sendConfirmationEmails property.
    */
    public function setSendConfirmationEmails(?bool $value): void {
        $this->sendConfirmationEmails = $value;
    }

}
