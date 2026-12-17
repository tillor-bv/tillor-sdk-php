<?php

namespace Tillor\Generated\Landing\Contact;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ContactPostRequestBody_journey implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $entryReferrer The entryReferrer property
    */
    private ?string $entryReferrer = null;
    
    /**
     * @var string|null $entryUrl The entryUrl property
    */
    private ?string $entryUrl = null;
    
    /**
     * @var array<string>|null $pages The pages property
    */
    private ?array $pages = null;
    
    /**
     * Instantiates a new ContactPostRequestBody_journey and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactPostRequestBody_journey
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactPostRequestBody_journey {
        return new ContactPostRequestBody_journey();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the entryReferrer property value. The entryReferrer property
     * @return string|null
    */
    public function getEntryReferrer(): ?string {
        return $this->entryReferrer;
    }

    /**
     * Gets the entryUrl property value. The entryUrl property
     * @return string|null
    */
    public function getEntryUrl(): ?string {
        return $this->entryUrl;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'entryReferrer' => fn(ParseNode $n) => $o->setEntryReferrer($n->getStringValue()),
            'entryUrl' => fn(ParseNode $n) => $o->setEntryUrl($n->getStringValue()),
            'pages' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setPages($val);
            },
        ];
    }

    /**
     * Gets the pages property value. The pages property
     * @return array<string>|null
    */
    public function getPages(): ?array {
        return $this->pages;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('entryReferrer', $this->getEntryReferrer());
        $writer->writeStringValue('entryUrl', $this->getEntryUrl());
        $writer->writeCollectionOfPrimitiveValues('pages', $this->getPages());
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
     * Sets the entryReferrer property value. The entryReferrer property
     * @param string|null $value Value to set for the entryReferrer property.
    */
    public function setEntryReferrer(?string $value): void {
        $this->entryReferrer = $value;
    }

    /**
     * Sets the entryUrl property value. The entryUrl property
     * @param string|null $value Value to set for the entryUrl property.
    */
    public function setEntryUrl(?string $value): void {
        $this->entryUrl = $value;
    }

    /**
     * Sets the pages property value. The pages property
     * @param array<string>|null $value Value to set for the pages property.
    */
    public function setPages(?array $value): void {
        $this->pages = $value;
    }

}
