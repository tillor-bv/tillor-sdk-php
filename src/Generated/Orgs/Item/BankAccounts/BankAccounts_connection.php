<?php

namespace Tillor\Generated\Orgs\Item\BankAccounts;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BankAccounts_connection implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var BankAccounts_connection_status|null $status The status property
    */
    private ?BankAccounts_connection_status $status = null;
    
    /**
     * @var string|null $validUntil The validUntil property
    */
    private ?string $validUntil = null;
    
    /**
     * Instantiates a new BankAccounts_connection and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BankAccounts_connection
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BankAccounts_connection {
        return new BankAccounts_connection();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(BankAccounts_connection_status::class)),
            'validUntil' => fn(ParseNode $n) => $o->setValidUntil($n->getStringValue()),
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
     * Gets the status property value. The status property
     * @return BankAccounts_connection_status|null
    */
    public function getStatus(): ?BankAccounts_connection_status {
        return $this->status;
    }

    /**
     * Gets the validUntil property value. The validUntil property
     * @return string|null
    */
    public function getValidUntil(): ?string {
        return $this->validUntil;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('validUntil', $this->getValidUntil());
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param BankAccounts_connection_status|null $value Value to set for the status property.
    */
    public function setStatus(?BankAccounts_connection_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the validUntil property value. The validUntil property
     * @param string|null $value Value to set for the validUntil property.
    */
    public function setValidUntil(?string $value): void {
        $this->validUntil = $value;
    }

}
