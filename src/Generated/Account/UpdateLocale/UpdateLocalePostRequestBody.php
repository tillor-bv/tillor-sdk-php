<?php

namespace Tillor\Generated\Account\UpdateLocale;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateLocalePostRequestBody implements AdditionalDataHolder, Parsable, \JsonSerializable 
{
    use \Tillor\Internal\ModelToArray;

    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UpdateLocalePostRequestBody_locale|null $locale The locale property
    */
    private ?UpdateLocalePostRequestBody_locale $locale = null;
    
    /**
     * Instantiates a new UpdateLocalePostRequestBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateLocalePostRequestBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateLocalePostRequestBody {
        return new UpdateLocalePostRequestBody();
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
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getEnumValue(UpdateLocalePostRequestBody_locale::class)),
        ];
    }

    /**
     * Gets the locale property value. The locale property
     * @return UpdateLocalePostRequestBody_locale|null
    */
    public function getLocale(): ?UpdateLocalePostRequestBody_locale {
        return $this->locale;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('locale', $this->getLocale());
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
     * Sets the locale property value. The locale property
     * @param UpdateLocalePostRequestBody_locale|null $value Value to set for the locale property.
    */
    public function setLocale(?UpdateLocalePostRequestBody_locale $value): void {
        $this->locale = $value;
    }

}
