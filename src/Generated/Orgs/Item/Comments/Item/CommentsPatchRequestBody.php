<?php

namespace Tillor\Generated\Orgs\Item\Comments\Item;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CommentsPatchRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $attachmentIds The attachmentIds property
    */
    private ?array $attachmentIds = null;
    
    /**
     * @var string|null $content The content property
    */
    private ?string $content = null;
    
    /**
     * @var CommentsPatchRequestBody_style|null $style The style property
    */
    private ?CommentsPatchRequestBody_style $style = null;
    
    /**
     * Instantiates a new CommentsPatchRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CommentsPatchRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CommentsPatchRequestBody {
        return new CommentsPatchRequestBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attachmentIds property value. The attachmentIds property
     * @return array<string>|null
    */
    public function getAttachmentIds(): ?array {
        return $this->attachmentIds;
    }

    /**
     * Gets the content property value. The content property
     * @return string|null
    */
    public function getContent(): ?string {
        return $this->content;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attachmentIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues('string');
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAttachmentIds($val);
            },
            'content' => fn(ParseNode $n) => $o->setContent($n->getStringValue()),
            'style' => fn(ParseNode $n) => $o->setStyle($n->getEnumValue(CommentsPatchRequestBody_style::class)),
        ];
    }

    /**
     * Gets the style property value. The style property
     * @return CommentsPatchRequestBody_style|null
    */
    public function getStyle(): ?CommentsPatchRequestBody_style {
        return $this->style;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('attachmentIds', $this->getAttachmentIds());
        $writer->writeStringValue('content', $this->getContent());
        $writer->writeEnumValue('style', $this->getStyle());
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
     * Sets the attachmentIds property value. The attachmentIds property
     * @param array<string>|null $value Value to set for the attachmentIds property.
    */
    public function setAttachmentIds(?array $value): void {
        $this->attachmentIds = $value;
    }

    /**
     * Sets the content property value. The content property
     * @param string|null $value Value to set for the content property.
    */
    public function setContent(?string $value): void {
        $this->content = $value;
    }

    /**
     * Sets the style property value. The style property
     * @param CommentsPatchRequestBody_style|null $value Value to set for the style property.
    */
    public function setStyle(?CommentsPatchRequestBody_style $value): void {
        $this->style = $value;
    }

}
