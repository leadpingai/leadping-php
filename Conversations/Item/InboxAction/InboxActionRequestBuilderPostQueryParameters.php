<?php

namespace Leadping\OpenApiClient\Conversations\Item\InboxAction;

/**
 * Returns false if the conversation's reply version has changed since the caller read it. Refresh the conversation before retrying.
*/
class InboxActionRequestBuilderPostQueryParameters 
{
    /**
     * @var string|null $action The inbox action to assign.
    */
    public ?string $action = null;
    
    /**
     * @var int|null $replyVersion The reply version observed when the action was selected.
    */
    public ?int $replyVersion = null;
    
    /**
     * Instantiates a new InboxActionRequestBuilderPostQueryParameters and sets the default values.
     * @param string|null $action The inbox action to assign.
     * @param int|null $replyVersion The reply version observed when the action was selected.
    */
    public function __construct(?string $action = null, ?int $replyVersion = null) {
        $this->action = $action;
        $this->replyVersion = $replyVersion;
    }

}
