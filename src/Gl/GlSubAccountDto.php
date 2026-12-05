<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\Common\Gl;

/**
 * A calculated sub-account code and its components.
 *
 * Format: {main_gl}.{person_code}.{suffix}.{instance}
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-009-002 (calculated sub-account code)
 */
class GlSubAccountDto
{
    /** @var string main GL account, e.g. '1234' */
    public $mainGl;
    /** @var string person / household member code, e.g. 'spouse' or 'P123' */
    public $personCode;
    /** @var string account type, e.g. 'RRSP' */
    public $accountType;
    /** @var string suffix used, e.g. 'RRSP' or '2' */
    public $suffix;
    /** @var int instance number, e.g. 1 */
    public $instance;
    /** @var string full calculated code, e.g. '1234.1.RRSP.1' or '1234.P123.2.1' */
    public $fullCode;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->mainGl     = $data['mainGl'] ?? '';
        $this->personCode = $data['personCode'] ?? '';
        $this->accountType= $data['accountType'] ?? '';
        $this->suffix     = $data['suffix'] ?? '';
        $this->instance   = (int)($data['instance'] ?? 0);
        $this->fullCode   = $data['fullCode'] ?? '';
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'mainGl'      => $this->mainGl,
            'personCode'  => $this->personCode,
            'accountType' => $this->accountType,
            'suffix'      => $this->suffix,
            'instance'    => $this->instance,
            'fullCode'    => $this->fullCode,
        ];
    }
}
