<?php

namespace Leadping\OpenApiClient\Conversations\Item\InboxAction;

/**
 * Assign an inbox action at the observed conversation reply version.
*/
class InboxActionRequestBuilderPostQueryParameters 
{
    /**
     * @var string|null $action 
    */
    public ?string $action = null;
    
    /**
     * @var int|null $replyVersion 
    */
    public ?int $replyVersion = null;
    
    /**
     * Instantiates a new InboxActionRequestBuilderPostQueryParameters and sets the default values.
     * @param string|null $action 
     * @param int|null $replyVersion 
    */
    public function __construct(?string $action = null, ?int $replyVersion = null) {
        $this->action = $action;
        $this->replyVersion = $replyVersion;
    }

}
