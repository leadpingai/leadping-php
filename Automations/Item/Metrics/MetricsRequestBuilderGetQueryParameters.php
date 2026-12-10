<?php

namespace Leadping\OpenApiClient\Automations\Item\Metrics;

use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * The start and end dates are inclusive. Select up to 365 days in a single reporting time zone.
*/
class MetricsRequestBuilderGetQueryParameters 
{
    /**
     * @var Date|null $end The last local reporting date.
    */
    public ?Date $end = null;
    
    /**
     * @var Date|null $start The first local reporting date.
    */
    public ?Date $start = null;
    
    /**
     * @var string|null $timeZoneId The time zone used to group runs into calendar days.
    */
    public ?string $timeZoneId = null;
    
    /**
     * Instantiates a new MetricsRequestBuilderGetQueryParameters and sets the default values.
     * @param Date|null $end The last local reporting date.
     * @param Date|null $start The first local reporting date.
     * @param string|null $timeZoneId The time zone used to group runs into calendar days.
    */
    public function __construct(?Date $end = null, ?Date $start = null, ?string $timeZoneId = null) {
        $this->end = $end;
        $this->start = $start;
        $this->timeZoneId = $timeZoneId;
    }

}
