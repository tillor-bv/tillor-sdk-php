<?php

namespace Tillor\Generated\Orgs\Item\Contacts;

/**
 * Lists contacts of every customer, newest first; `search` matches name or email.
*/
class ContactsRequestBuilderGetQueryParameters 
{
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * Instantiates a new ContactsRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $limit 
     * @param string|null $search 
    */
    public function __construct(?int $limit = null, ?string $search = null) {
        $this->limit = $limit;
        $this->search = $search;
    }

}
