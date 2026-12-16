<?php

namespace Tillor\Generated\Orgs\Item\TaskViews\Groups;

use DateTime;

/**
 * Resolves a saved view or an unsaved draft definition into grouped, paginated tasks.
*/
class GroupsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $definition 
    */
    public ?string $definition = null;
    
    /**
     * @var DateTime|null $dueFrom 
    */
    public ?DateTime $dueFrom = null;
    
    /**
     * @var DateTime|null $dueTo 
    */
    public ?DateTime $dueTo = null;
    
    /**
     * @var string|null $groupKey 
    */
    public ?string $groupKey = null;
    
    /**
     * @var bool|null $includeTaskPool 
    */
    public ?bool $includeTaskPool = null;
    
    /**
     * @var int|null $limit 
    */
    public ?int $limit = null;
    
    /**
     * @var int|null $page 
    */
    public ?int $page = null;
    
    /**
     * @var string|null $poolSearch 
    */
    public ?string $poolSearch = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $viewId 
    */
    public ?string $viewId = null;
    
    /**
     * Instantiates a new GroupsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $definition 
     * @param DateTime|null $dueFrom 
     * @param DateTime|null $dueTo 
     * @param string|null $groupKey 
     * @param bool|null $includeTaskPool 
     * @param int|null $limit 
     * @param int|null $page 
     * @param string|null $poolSearch 
     * @param string|null $search 
     * @param string|null $viewId 
    */
    public function __construct(?string $definition = null, ?DateTime $dueFrom = null, ?DateTime $dueTo = null, ?string $groupKey = null, ?bool $includeTaskPool = null, ?int $limit = null, ?int $page = null, ?string $poolSearch = null, ?string $search = null, ?string $viewId = null) {
        $this->definition = $definition;
        $this->dueFrom = $dueFrom;
        $this->dueTo = $dueTo;
        $this->groupKey = $groupKey;
        $this->includeTaskPool = $includeTaskPool;
        $this->limit = $limit;
        $this->page = $page;
        $this->poolSearch = $poolSearch;
        $this->search = $search;
        $this->viewId = $viewId;
    }

}
