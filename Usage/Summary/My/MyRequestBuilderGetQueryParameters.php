<?php

namespace Leadping\OpenApiClient\Usage\Summary\My;

use DateTime;

/**
 * Returns current-organization usage totals for the active billing period, including spend, limits, and event summary data.
*/
class MyRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $periodEnd End of the usage reporting period.
    */
    public ?DateTime $periodEnd = null;
    
    /**
     * @var DateTime|null $periodStart The period start.
    */
    public ?DateTime $periodStart = null;
    
    /**
     * Instantiates a new MyRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $periodEnd End of the usage reporting period.
     * @param DateTime|null $periodStart The period start.
    */
    public function __construct(?DateTime $periodEnd = null, ?DateTime $periodStart = null) {
        $this->periodEnd = $periodEnd;
        $this->periodStart = $periodStart;
    }

}
