<?php

namespace Leadping\OpenApiClient\Analytics\My\Sources\Item;

use DateTime;

/**
 * Get dashboard metrics for one source in the current organization.
*/
class WithSourceItemRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $endAt 
    */
    public ?DateTime $endAt = null;
    
    /**
     * @var DateTime|null $startAt 
    */
    public ?DateTime $startAt = null;
    
    /**
     * Instantiates a new WithSourceItemRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $endAt 
     * @param DateTime|null $startAt 
    */
    public function __construct(?DateTime $endAt = null, ?DateTime $startAt = null) {
        $this->endAt = $endAt;
        $this->startAt = $startAt;
    }

}
