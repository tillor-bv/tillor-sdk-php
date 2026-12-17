<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\NameMatchSuggestions;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NameMatchSuggestionsGetResponse_contacts implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var NameMatchSuggestionsGetResponse_contacts_customer|null $customer The customer property
    */
    private ?NameMatchSuggestionsGetResponse_contacts_customer $customer = null;
    
    /**
     * @var string|null $customerId The customerId property
    */
    private ?string $customerId = null;
    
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
     * @var NameMatchSuggestionsGetResponse_contacts_relation|null $relation The relation property
    */
    private ?NameMatchSuggestionsGetResponse_contacts_relation $relation = null;
    
    /**
     * @var string|null $relationOther The relationOther property
    */
    private ?string $relationOther = null;
    
    /**
     * Instantiates a new NameMatchSuggestionsGetResponse_contacts and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NameMatchSuggestionsGetResponse_contacts
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NameMatchSuggestionsGetResponse_contacts {
        return new NameMatchSuggestionsGetResponse_contacts();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the customer property value. The customer property
     * @return NameMatchSuggestionsGetResponse_contacts_customer|null
    */
    public function getCustomer(): ?NameMatchSuggestionsGetResponse_contacts_customer {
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getObjectValue([NameMatchSuggestionsGetResponse_contacts_customer::class, 'createFromDiscriminatorValue'])),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'relation' => fn(ParseNode $n) => $o->setRelation($n->getEnumValue(NameMatchSuggestionsGetResponse_contacts_relation::class)),
            'relationOther' => fn(ParseNode $n) => $o->setRelationOther($n->getStringValue()),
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
     * Gets the relation property value. The relation property
     * @return NameMatchSuggestionsGetResponse_contacts_relation|null
    */
    public function getRelation(): ?NameMatchSuggestionsGetResponse_contacts_relation {
        return $this->relation;
    }

    /**
     * Gets the relationOther property value. The relationOther property
     * @return string|null
    */
    public function getRelationOther(): ?string {
        return $this->relationOther;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('customer', $this->getCustomer());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeEnumValue('relation', $this->getRelation());
        $writer->writeStringValue('relationOther', $this->getRelationOther());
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
     * Sets the customer property value. The customer property
     * @param NameMatchSuggestionsGetResponse_contacts_customer|null $value Value to set for the customer property.
    */
    public function setCustomer(?NameMatchSuggestionsGetResponse_contacts_customer $value): void {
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
     * Sets the relation property value. The relation property
     * @param NameMatchSuggestionsGetResponse_contacts_relation|null $value Value to set for the relation property.
    */
    public function setRelation(?NameMatchSuggestionsGetResponse_contacts_relation $value): void {
        $this->relation = $value;
    }

    /**
     * Sets the relationOther property value. The relationOther property
     * @param string|null $value Value to set for the relationOther property.
    */
    public function setRelationOther(?string $value): void {
        $this->relationOther = $value;
    }

}
