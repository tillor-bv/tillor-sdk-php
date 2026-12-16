<?php

namespace Tillor\Generated\Orgs\Item\Audit\Export;

use DateTime;

/**
 * Exports every audit log entry in the period as a ZIP archive with the data file (CSV or JSON Lines, UTC timestamps), a manifest with its SHA-256 checksum, row count and exporter, and a sha256sum-compatible checksum file. The export is itself recorded in the audit log with the same checksum.
*/
class ExportRequestBuilderGetQueryParameters 
{
    /**
     * @var GetFormatQueryParameterType|null $format 
    */
    public ?GetFormatQueryParameterType $format = null;
    
    /**
     * @var DateTime|null $from 
    */
    public ?DateTime $from = null;
    
    /**
     * @var DateTime|null $to 
    */
    public ?DateTime $to = null;
    
    /**
     * Instantiates a new ExportRequestBuilderGetQueryParameters and sets the default values.
     * @param GetFormatQueryParameterType|null $format 
     * @param DateTime|null $from 
     * @param DateTime|null $to 
    */
    public function __construct(?GetFormatQueryParameterType $format = null, ?DateTime $from = null, ?DateTime $to = null) {
        $this->format = $format;
        $this->from = $from;
        $this->to = $to;
    }

}
