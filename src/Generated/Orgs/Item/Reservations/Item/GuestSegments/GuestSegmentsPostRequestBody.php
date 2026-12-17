<?php

namespace Tillor\Generated\Orgs\Item\Reservations\Item\GuestSegments;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class GuestSegmentsPostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $endsOn The endsOn property
    */
    private ?DateTime $endsOn = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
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
     * @var DateTime|null $startsOn The startsOn property
    */
    private ?DateTime $startsOn = null;
    
    /**
     * Instantiates a new GuestSegmentsPostRequestBody and sets the default values.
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
     * @return GuestSegmentsPostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GuestSegmentsPostRequestBody {
        return new GuestSegmentsPostRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the endsOn property value. The endsOn property
     * @return DateTime|null
    */
    public function getEndsOn(): ?DateTime {
        return $this->endsOn;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'endsOn' => fn(ParseNode $n) => $o->setEndsOn($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'note' => fn(ParseNode $n) => $o->setNote($n->getStringValue()),
            'numberOfAdults' => fn(ParseNode $n) => $o->setNumberOfAdults($n->getIntegerValue()),
            'numberOfAnimals' => fn(ParseNode $n) => $o->setNumberOfAnimals($n->getIntegerValue()),
            'numberOfChildren' => fn(ParseNode $n) => $o->setNumberOfChildren($n->getIntegerValue()),
            'numberOfToddlers' => fn(ParseNode $n) => $o->setNumberOfToddlers($n->getIntegerValue()),
            'startsOn' => fn(ParseNode $n) => $o->setStartsOn($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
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
     * Gets the startsOn property value. The startsOn property
     * @return DateTime|null
    */
    public function getStartsOn(): ?DateTime {
        return $this->startsOn;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('endsOn', $this->getEndsOn());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('note', $this->getNote());
        $writer->writeIntegerValue('numberOfAdults', $this->getNumberOfAdults());
        $writer->writeIntegerValue('numberOfAnimals', $this->getNumberOfAnimals());
        $writer->writeIntegerValue('numberOfChildren', $this->getNumberOfChildren());
        $writer->writeIntegerValue('numberOfToddlers', $this->getNumberOfToddlers());
        $writer->writeDateTimeValue('startsOn', $this->getStartsOn());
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
     * Sets the endsOn property value. The endsOn property
     * @param DateTime|null $value Value to set for the endsOn property.
    */
    public function setEndsOn(?DateTime $value): void {
        $this->endsOn = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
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
     * Sets the startsOn property value. The startsOn property
     * @param DateTime|null $value Value to set for the startsOn property.
    */
    public function setStartsOn(?DateTime $value): void {
        $this->startsOn = $value;
    }

}
