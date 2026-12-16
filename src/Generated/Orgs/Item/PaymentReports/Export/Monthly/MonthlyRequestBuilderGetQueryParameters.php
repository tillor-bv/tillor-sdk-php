<?php

namespace Tillor\Generated\Orgs\Item\PaymentReports\Export\Monthly;

/**
 * Returns one merged export file for payment reports in the selected range. Use year + month (1-12) for the Brussels calendar month of each report's settlement date, or year + period (0-12) for the Admisol book period (period 0 = 1 January book date; 1-12 = remaining calendar months). Format depends on the active accounting integration.
*/
class MonthlyRequestBuilderGetQueryParameters 
{
    /**
     * @var int|null $month 
    */
    public ?int $month = null;
    
    /**
     * @var int|null $period 
    */
    public ?int $period = null;
    
    /**
     * @var int|null $year 
    */
    public ?int $year = null;
    
    /**
     * Instantiates a new MonthlyRequestBuilderGetQueryParameters and sets the default values.
     * @param int|null $month 
     * @param int|null $period 
     * @param int|null $year 
    */
    public function __construct(?int $month = null, ?int $period = null, ?int $year = null) {
        $this->month = $month;
        $this->period = $period;
        $this->year = $year;
    }

}
