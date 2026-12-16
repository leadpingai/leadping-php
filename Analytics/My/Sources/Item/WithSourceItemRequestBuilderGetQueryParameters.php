<?php

namespace Leadping\OpenApiClient\Analytics\My\Sources\Item;

use DateTime;

/**
 * Returns dashboard metrics for leads from a single source within the selected date range in the current organization.
*/
class WithSourceItemRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $endAt Optional end of the reporting period.
    */
    public ?DateTime $endAt = null;
    
    /**
     * @var DateTime|null $startAt Optional start of the reporting period.
    */
    public ?DateTime $startAt = null;
    
    /**
     * Instantiates a new WithSourceItemRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $endAt Optional end of the reporting period.
     * @param DateTime|null $startAt Optional start of the reporting period.
    */
    public function __construct(?DateTime $endAt = null, ?DateTime $startAt = null) {
        $this->endAt = $endAt;
        $this->startAt = $startAt;
    }

}
