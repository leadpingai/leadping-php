<?php

namespace Leadping\OpenApiClient\PhoneNumbers\Item\Warmup;

use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Returns warmup status for the selected phone number, including sending limits and recent events used to pace delivery.
*/
class WarmupRequestBuilderGetQueryParameters 
{
    /**
     * @var Date|null $endDate End date of the reporting period.
    */
    public ?Date $endDate = null;
    
    /**
     * @var Date|null $startDate Start date of the reporting period.
    */
    public ?Date $startDate = null;
    
    /**
     * @var int|null $windowDays The window days.
    */
    public ?int $windowDays = null;
    
    /**
     * Instantiates a new WarmupRequestBuilderGetQueryParameters and sets the default values.
     * @param Date|null $endDate End date of the reporting period.
     * @param Date|null $startDate Start date of the reporting period.
     * @param int|null $windowDays The window days.
    */
    public function __construct(?Date $endDate = null, ?Date $startDate = null, ?int $windowDays = null) {
        $this->endDate = $endDate;
        $this->startDate = $startDate;
        $this->windowDays = $windowDays;
    }

}
