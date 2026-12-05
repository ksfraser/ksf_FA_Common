<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\Common\Gl;

/**
 * A suffix mapping entry: account type -> display suffix + cradle-to-grave order.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-009-003 (suffix mapping alpha vs numeric)
 */
class GlSuffixMapDto
{
    /** @var int|null */
    public $id;
    /** @var string e.g. 'RESP', 'RRSP', 'TFSA', 'FHSP', 'RDSP', 'RRIF' */
    public $accountType;
    /** @var string|null alpha suffix, e.g. 'RESP' (null when numeric-only) */
    public $suffixAlpha;
    /** @var int|null numeric suffix, e.g. 1 (null when alpha-only) */
    public $suffixNumeric;
    /** @var int cradle-to-grave sort order (lower = earlier in life) */
    public $sortOrder;
    /** @var bool */
    public $isActive;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->id          = $data['id'] ?? null;
        $this->accountType = $data['accountType'] ?? '';
        $this->suffixAlpha = $data['suffixAlpha'] ?? null;
        $this->suffixNumeric = $data['suffixNumeric'] ?? null;
        $this->sortOrder   = (int)($data['sortOrder'] ?? 0);
        $this->isActive    = !empty($data['isActive']);
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'accountType'  => $this->accountType,
            'suffixAlpha'  => $this->suffixAlpha,
            'suffixNumeric'=> $this->suffixNumeric,
            'sortOrder'    => $this->sortOrder,
            'isActive'     => $this->isActive,
        ];
    }
}
