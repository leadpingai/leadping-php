<?php

namespace Leadping\OpenApiClient\Analytics\My\MessageTemplates;

use DateTime;

/**
 * Counts provider-accepted sends in the reporting period and attributes the first prospect reply within seven days of a send.
*/
class MessageTemplatesRequestBuilderGetQueryParameters 
{
    /**
     * @var DateTime|null $endAt The end of the reporting period.
    */
    public ?DateTime $endAt = null;
    
    /**
     * @var DateTime|null $startAt The start of the reporting period.
    */
    public ?DateTime $startAt = null;
    
    /**
     * Instantiates a new MessageTemplatesRequestBuilderGetQueryParameters and sets the default values.
     * @param DateTime|null $endAt The end of the reporting period.
     * @param DateTime|null $startAt The start of the reporting period.
    */
    public function __construct(?DateTime $endAt = null, ?DateTime $startAt = null) {
        $this->endAt = $endAt;
        $this->startAt = $startAt;
    }

}
