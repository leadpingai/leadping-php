<?php

namespace Leadping\OpenApiClient\PhoneNumbers\Item\Status;

use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * Returns provider and Leadping status for a phone number, including messaging warmup, assignments, and verification state.
*/
class StatusRequestBuilderGetQueryParameters 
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
     * Instantiates a new StatusRequestBuilderGetQueryParameters and sets the default values.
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
