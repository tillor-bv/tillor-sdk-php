<?php

namespace Tillor\Generated\Orgs\Item\ReservationGroups\Item\Stays;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class StaysPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $checkIn The checkIn property
    */
    private ?DateTime $checkIn = null;
    
    /**
     * @var DateTime|null $checkOut The checkOut property
    */
    private ?DateTime $checkOut = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
    /**
     * @var array<string>|null $licensePlates The licensePlates property
    */
    private ?array $licensePlates = null;
    
    /**
     * @var string|null $note The note property
    */
    private ?string $note = null;
    
    /**
     * @var int|null $numberOfAdults The numberOfAdults property
    */
    private ?int $numberOfAdults = null;
    
    /**
     * @var int|null $numberOfAnimals The numberOfAnimals property
    */
    private ?int $numberOfAnimals = null;
    
    /**
     * @var int|null $numberOfChildren The numberOfChildren property
    */
    private ?int $numberOfChildren = null;
    
    /**
     * @var int|null $numberOfToddlers The numberOfToddlers property
    */
    private ?int $numberOfToddlers = null;
    
    /**
     * @var string|null $preferredTerrainId The preferredTerrainId property
    */
    private ?string $preferredTerrainId = null;
    
    /**
     * Instantiates a new StaysPostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setNumberOfAnimals(0);
        $this->setNumberOfChildren(0);
        $this->setNumberOfToddlers(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StaysPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StaysPostRequestBody {
        return new StaysPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
     * @return DateTime|null
    */
    public function getCheckOut(): ?DateTime {
        return $this->checkOut;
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
            'checkIn' => fn(ParseNode $n) => $o->setCheckIn($n->getDateTimeValue()),
            'checkOut' => fn(ParseNode $n) => $o->setCheckOut($n->getDateTimeValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'licensePlates' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLicensePlates($val);
            },
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'numberOfAdults' => fn(ParseNode $n) => $o->setNumberOfAdults($n->getIntegerValue()),
            'numberOfAnimals' => fn(ParseNode $n) => $o->setNumberOfAnimals($n->getIntegerValue()),
            'numberOfChildren' => fn(ParseNode $n) => $o->setNumberOfChildren($n->getIntegerValue()),
            'numberOfToddlers' => fn(ParseNode $n) => $o->setNumberOfToddlers($n->getIntegerValue()),
            'preferredTerrainId' => fn(ParseNode $n) => $o->setPreferredTerrainId($n->getStringValue()),
        ];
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
     * @return int|null
    */
    public function getNumberOfAdults(): ?int {
        return $this->numberOfAdults;
    }

    /**
     * Gets the numberOfAnimals property value. The numberOfAnimals property
     * @return int|null
    */
    public function getNumberOfAnimals(): ?int {
        return $this->numberOfAnimals;
    }

    /**
     * Gets the numberOfChildren property value. The numberOfChildren property
     * @return int|null
    */
    public function getNumberOfChildren(): ?int {
        return $this->numberOfChildren;
    }

    /**
     * Gets the numberOfToddlers property value. The numberOfToddlers property
     * @return int|null
    */
    public function getNumberOfToddlers(): ?int {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('checkIn', $this->getCheckIn());
        $writer->writeDateTimeValue('checkOut', $this->getCheckOut());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeCollectionOfPrimitiveValues('licensePlates', $this->getLicensePlates());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeIntegerValue('numberOfAdults', $this->getNumberOfAdults());
        $writer->writeIntegerValue('numberOfAnimals', $this->getNumberOfAnimals());
        $writer->writeIntegerValue('numberOfChildren', $this->getNumberOfChildren());
        $writer->writeIntegerValue('numberOfToddlers', $this->getNumberOfToddlers());
        $writer->writeStringValue('preferredTerrainId', $this->getPreferredTerrainId());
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
     * Sets the checkIn property value. The checkIn property
     * @param DateTime|null $value Value to set for the checkIn property.
    */
    public function setCheckIn(?DateTime $value): void {
        $this->checkIn = $value;
    }

    /**
     * Sets the checkOut property value. The checkOut property
     * @param DateTime|null $value Value to set for the checkOut property.
    */
    public function setCheckOut(?DateTime $value): void {
        $this->checkOut = $value;
    }

    /**
     * Sets the customerId property value. The customerId property
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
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
     * @param int|null $value Value to set for the numberOfAdults property.
    */
    public function setNumberOfAdults(?int $value): void {
        $this->numberOfAdults = $value;
    }

    /**
     * Sets the numberOfAnimals property value. The numberOfAnimals property
     * @param int|null $value Value to set for the numberOfAnimals property.
    */
    public function setNumberOfAnimals(?int $value): void {
        $this->numberOfAnimals = $value;
    }

    /**
     * Sets the numberOfChildren property value. The numberOfChildren property
     * @param int|null $value Value to set for the numberOfChildren property.
    */
    public function setNumberOfChildren(?int $value): void {
        $this->numberOfChildren = $value;
    }

    /**
     * Sets the numberOfToddlers property value. The numberOfToddlers property
     * @param int|null $value Value to set for the numberOfToddlers property.
    */
    public function setNumberOfToddlers(?int $value): void {
        $this->numberOfToddlers = $value;
    }

    /**
     * Sets the preferredTerrainId property value. The preferredTerrainId property
     * @param string|null $value Value to set for the preferredTerrainId property.
    */
    public function setPreferredTerrainId(?string $value): void {
        $this->preferredTerrainId = $value;
    }

}
