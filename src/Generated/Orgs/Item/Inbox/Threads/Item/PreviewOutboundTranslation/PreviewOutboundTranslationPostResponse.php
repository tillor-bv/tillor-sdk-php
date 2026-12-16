<?php

namespace Tillor\Generated\Orgs\Item\Inbox\Threads\Item\PreviewOutboundTranslation;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PreviewOutboundTranslationPostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $needed The needed property
    */
    private ?bool $needed = null;
    
    /**
     * @var bool|null $sameLanguage The sameLanguage property
    */
    private ?bool $sameLanguage = null;
    
    /**
     * @var string|null $sourceLanguageName The sourceLanguageName property
    */
    private ?string $sourceLanguageName = null;
    
    /**
     * @var string|null $sourceLocale The sourceLocale property
    */
    private ?string $sourceLocale = null;
    
    /**
     * @var string|null $targetLanguageName The targetLanguageName property
    */
    private ?string $targetLanguageName = null;
    
    /**
     * @var string|null $targetLocale The targetLocale property
    */
    private ?string $targetLocale = null;
    
    /**
     * @var PreviewOutboundTranslationPostResponse_translatedBody|null $translatedBody The translatedBody property
    */
    private ?PreviewOutboundTranslationPostResponse_translatedBody $translatedBody = null;
    
    /**
     * Instantiates a new PreviewOutboundTranslationPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PreviewOutboundTranslationPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PreviewOutboundTranslationPostResponse {
        return new PreviewOutboundTranslationPostResponse();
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
            'needed' => fn(ParseNode $n) => $o->setNeeded($n->getBooleanValue()),
            'sameLanguage' => fn(ParseNode $n) => $o->setSameLanguage($n->getBooleanValue()),
            'sourceLanguageName' => fn(ParseNode $n) => $o->setSourceLanguageName($n->getStringValue()),
            'sourceLocale' => fn(ParseNode $n) => $o->setSourceLocale($n->getStringValue()),
            'targetLanguageName' => fn(ParseNode $n) => $o->setTargetLanguageName($n->getStringValue()),
            'targetLocale' => fn(ParseNode $n) => $o->setTargetLocale($n->getStringValue()),
            'translatedBody' => fn(ParseNode $n) => $o->setTranslatedBody($n->getObjectValue([PreviewOutboundTranslationPostResponse_translatedBody::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the needed property value. The needed property
     * @return bool|null
    */
    public function getNeeded(): ?bool {
        return $this->needed;
    }

    /**
     * Gets the sameLanguage property value. The sameLanguage property
     * @return bool|null
    */
    public function getSameLanguage(): ?bool {
        return $this->sameLanguage;
    }

    /**
     * Gets the sourceLanguageName property value. The sourceLanguageName property
     * @return string|null
    */
    public function getSourceLanguageName(): ?string {
        return $this->sourceLanguageName;
    }

    /**
     * Gets the sourceLocale property value. The sourceLocale property
     * @return string|null
    */
    public function getSourceLocale(): ?string {
        return $this->sourceLocale;
    }

    /**
     * Gets the targetLanguageName property value. The targetLanguageName property
     * @return string|null
    */
    public function getTargetLanguageName(): ?string {
        return $this->targetLanguageName;
    }

    /**
     * Gets the targetLocale property value. The targetLocale property
     * @return string|null
    */
    public function getTargetLocale(): ?string {
        return $this->targetLocale;
    }

    /**
     * Gets the translatedBody property value. The translatedBody property
     * @return PreviewOutboundTranslationPostResponse_translatedBody|null
    */
    public function getTranslatedBody(): ?PreviewOutboundTranslationPostResponse_translatedBody {
        return $this->translatedBody;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('needed', $this->getNeeded());
        $writer->writeBooleanValue('sameLanguage', $this->getSameLanguage());
        $writer->writeStringValue('sourceLanguageName', $this->getSourceLanguageName());
        $writer->writeStringValue('sourceLocale', $this->getSourceLocale());
        $writer->writeStringValue('targetLanguageName', $this->getTargetLanguageName());
        $writer->writeStringValue('targetLocale', $this->getTargetLocale());
        $writer->writeObjectValue('translatedBody', $this->getTranslatedBody());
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
     * Sets the needed property value. The needed property
     * @param bool|null $value Value to set for the needed property.
    */
    public function setNeeded(?bool $value): void {
        $this->needed = $value;
    }

    /**
     * Sets the sameLanguage property value. The sameLanguage property
     * @param bool|null $value Value to set for the sameLanguage property.
    */
    public function setSameLanguage(?bool $value): void {
        $this->sameLanguage = $value;
    }

    /**
     * Sets the sourceLanguageName property value. The sourceLanguageName property
     * @param string|null $value Value to set for the sourceLanguageName property.
    */
    public function setSourceLanguageName(?string $value): void {
        $this->sourceLanguageName = $value;
    }

    /**
     * Sets the sourceLocale property value. The sourceLocale property
     * @param string|null $value Value to set for the sourceLocale property.
    */
    public function setSourceLocale(?string $value): void {
        $this->sourceLocale = $value;
    }

    /**
     * Sets the targetLanguageName property value. The targetLanguageName property
     * @param string|null $value Value to set for the targetLanguageName property.
    */
    public function setTargetLanguageName(?string $value): void {
        $this->targetLanguageName = $value;
    }

    /**
     * Sets the targetLocale property value. The targetLocale property
     * @param string|null $value Value to set for the targetLocale property.
    */
    public function setTargetLocale(?string $value): void {
        $this->targetLocale = $value;
    }

    /**
     * Sets the translatedBody property value. The translatedBody property
     * @param PreviewOutboundTranslationPostResponse_translatedBody|null $value Value to set for the translatedBody property.
    */
    public function setTranslatedBody(?PreviewOutboundTranslationPostResponse_translatedBody $value): void {
        $this->translatedBody = $value;
    }

}
