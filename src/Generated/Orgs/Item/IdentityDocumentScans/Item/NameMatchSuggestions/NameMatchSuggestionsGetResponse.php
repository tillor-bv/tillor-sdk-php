<?php

namespace Tillor\Generated\Orgs\Item\IdentityDocumentScans\Item\NameMatchSuggestions;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class NameMatchSuggestionsGetResponse implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<NameMatchSuggestionsGetResponse_contacts>|null $contacts The contacts property
    */
    private ?array $contacts = null;
    
    /**
     * Instantiates a new NameMatchSuggestionsGetResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return NameMatchSuggestionsGetResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): NameMatchSuggestionsGetResponse {
        return new NameMatchSuggestionsGetResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contacts property value. The contacts property
     * @return array<NameMatchSuggestionsGetResponse_contacts>|null
    */
    public function getContacts(): ?array {
        return $this->contacts;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contacts' => fn(ParseNode $n) => $o->setContacts($n->getCollectionOfObjectValues([NameMatchSuggestionsGetResponse_contacts::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('contacts', $this->getContacts());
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
     * Sets the contacts property value. The contacts property
     * @param array<NameMatchSuggestionsGetResponse_contacts>|null $value Value to set for the contacts property.
    */
    public function setContacts(?array $value): void {
        $this->contacts = $value;
    }

}
