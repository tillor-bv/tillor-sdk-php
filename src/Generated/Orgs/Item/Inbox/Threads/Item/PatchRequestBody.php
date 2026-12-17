<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PatchRequestBody_aiAssistantMode|null $aiAssistantMode The aiAssistantMode property
    */
    private ?PatchRequestBody_aiAssistantMode $aiAssistantMode = null;
    
    /**
     * @var bool|null $hasUnread The hasUnread property
    */
    private ?bool $hasUnread = null;
    
    /**
     * @var array<string>|null $tagIds The tagIds property
    */
    private ?array $tagIds = null;
    
    /**
     * Instantiates a new PatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PatchRequestBody {
        return new PatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiAssistantMode property value. The aiAssistantMode property
     * @return PatchRequestBody_aiAssistantMode|null
    */
    public function getAiAssistantMode(): ?PatchRequestBody_aiAssistantMode {
        return $this->aiAssistantMode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiAssistantMode' => fn(ParseNode $n) => $o->setAiAssistantMode($n->getEnumValue(PatchRequestBody_aiAssistantMode::class)),
            'hasUnread' => fn(ParseNode $n) => $o->setHasUnread($n->getBooleanValue()),
            'tagIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTagIds($val);
            },
        ];
    }

    /**
     * Gets the hasUnread property value. The hasUnread property
     * @return bool|null
    */
    public function getHasUnread(): ?bool {
        return $this->hasUnread;
    }

    /**
     * Gets the tagIds property value. The tagIds property
     * @return array<string>|null
    */
    public function getTagIds(): ?array {
        return $this->tagIds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('aiAssistantMode', $this->getAiAssistantMode());
        $writer->writeBooleanValue('hasUnread', $this->getHasUnread());
        $writer->writeCollectionOfPrimitiveValues('tagIds', $this->getTagIds());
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
     * Sets the aiAssistantMode property value. The aiAssistantMode property
     * @param PatchRequestBody_aiAssistantMode|null $value Value to set for the aiAssistantMode property.
    */
    public function setAiAssistantMode(?PatchRequestBody_aiAssistantMode $value): void {
        $this->aiAssistantMode = $value;
    }

    /**
     * Sets the hasUnread property value. The hasUnread property
     * @param bool|null $value Value to set for the hasUnread property.
    */
    public function setHasUnread(?bool $value): void {
        $this->hasUnread = $value;
    }

    /**
     * Sets the tagIds property value. The tagIds property
     * @param array<string>|null $value Value to set for the tagIds property.
    */
    public function setTagIds(?array $value): void {
        $this->tagIds = $value;
    }

}
