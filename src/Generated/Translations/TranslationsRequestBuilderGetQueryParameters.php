<?php

namespace Tillor\Generated\Translations;

/**
 * Fetches frontend-safe translations for a specific locale. Optionally filters by a JSON path (e.g., 'modules.customers'). Notifications are excluded for security reasons.
*/
class TranslationsRequestBuilderGetQueryParameters 
{
    /**
     * @var GetLocaleQueryParameterType|null $locale 
    */
    public ?GetLocaleQueryParameterType $locale = null;
    
    /**
     * @var string|null $path 
    */
    public ?string $path = null;
    
    /**
     * Instantiates a new TranslationsRequestBuilderGetQueryParameters and sets the default values.
     * @param GetLocaleQueryParameterType|null $locale 
     * @param string|null $path 
    */
    public function __construct(?GetLocaleQueryParameterType $locale = null, ?string $path = null) {
        $this->locale = $locale;
        $this->path = $path;
    }

}
