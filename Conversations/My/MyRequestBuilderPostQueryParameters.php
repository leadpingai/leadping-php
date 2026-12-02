<?php

namespace Leadping\OpenApiClient\Conversations\My;

/**
 * Lists the current user's lead conversations with paging and sorting for inbox views, recent follow-up, and communication history.
*/
class MyRequestBuilderPostQueryParameters 
{
    /**
     * @var string|null $action Restricts conversations to this evaluated inbox action.
    */
    public ?string $action = null;
    
    /**
     * @var string|null $archiveFilter Optional filter selecting active, archived, or all lead conversations.
    */
    public ?string $archiveFilter = null;
    
    /**
     * @var bool|null $contactable Whether to include only conversations where calling is available.
    */
    public ?bool $contactable = null;
    
    /**
     * @var bool|null $groupByAction Groups the queue by inbox action before paging.
    */
    public ?bool $groupByAction = null;
    
    /**
     * @var bool|null $priority Orders the full filtered inbox by the next action before paging.
    */
    public ?bool $priority = null;
    
    /**
     * @var string|null $selectedConversationId Optional selected thread to include when it still matches the priority inbox.
    */
    public ?string $selectedConversationId = null;
    
    /**
     * @var bool|null $textingAvailable Whether to include only conversations where texting is available.
    */
    public ?bool $textingAvailable = null;
    
    /**
     * Instantiates a new MyRequestBuilderPostQueryParameters and sets the default values.
     * @param string|null $action Restricts conversations to this evaluated inbox action.
     * @param string|null $archiveFilter Optional filter selecting active, archived, or all lead conversations.
     * @param bool|null $contactable Whether to include only conversations where calling is available.
     * @param bool|null $groupByAction Groups the queue by inbox action before paging.
     * @param bool|null $priority Orders the full filtered inbox by the next action before paging.
     * @param string|null $selectedConversationId Optional selected thread to include when it still matches the priority inbox.
     * @param bool|null $textingAvailable Whether to include only conversations where texting is available.
    */
    public function __construct(?string $action = null, ?string $archiveFilter = null, ?bool $contactable = null, ?bool $groupByAction = null, ?bool $priority = null, ?string $selectedConversationId = null, ?bool $textingAvailable = null) {
        $this->action = $action;
        $this->archiveFilter = $archiveFilter;
        $this->contactable = $contactable;
        $this->groupByAction = $groupByAction;
        $this->priority = $priority;
        $this->selectedConversationId = $selectedConversationId;
        $this->textingAvailable = $textingAvailable;
    }

}
