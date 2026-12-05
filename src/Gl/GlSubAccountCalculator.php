<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\Common\Gl;

use ksfraser\FrontAccounting\Common\Gl\GlSuffixMapDto;
use ksfraser\FrontAccounting\Common\Gl\GlSubAccountDto;

/**
 * GlSubAccountCalculator — pure calculation of sub-account GL codes.
 *
 * Given a main GL account, a person code, an account type, a suffix, and an
 * instance number, builds the full sub-account code:
 *   {mainGl}.{personCode}.{suffix}.{instance}
 *
 * Framework-agnostic: no database access.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-009 (calculated sub-account GL codes)
 */
class GlSubAccountCalculator
{
    /** @var bool whether alpha suffixes are permitted */
    private $allowAlpha;

    /**
     * @param bool $allowAlpha
     */
    public function __construct(bool $allowAlpha = false)
    {
        $this->allowAlpha = $allowAlpha;
    }

    /**
     * Select the suffix for an account type based on the suffix map and alpha setting.
     *
     * @param GlSuffixMapDto $map
     * @return string the suffix string (alpha or numeric)
     * @throws \InvalidArgumentException when no usable suffix exists
     */
    public function selectSuffix(GlSuffixMapDto $map): string
    {
        if ($this->allowAlpha && $map->suffixAlpha !== null && $map->suffixAlpha !== '') {
            return $map->suffixAlpha;
        }
        if ($map->suffixNumeric !== null) {
            return (string) $map->suffixNumeric;
        }
        if ($map->suffixAlpha !== null && $map->suffixAlpha !== '') {
            return $map->suffixAlpha;
        }
        throw new \InvalidArgumentException(
            sprintf('No usable suffix for account type "%s" (allowAlpha=%s)', $map->accountType, $this->allowAlpha ? 'true' : 'false')
        );
    }

    /**
     * Build the full sub-account code.
     *
     * Format: {mainGl}.{personCode}.{suffix}.{instance}
     *
     * @param string $mainGl
     * @param string $personCode
     * @param string $suffix
     * @param int $instance
     * @return string
     */
    public function buildCode(string $mainGl, string $personCode, string $suffix, int $instance): string
    {
        return sprintf('%s.%s.%s.%d', $mainGl, $personCode, $suffix, $instance);
    }

    /**
     * Full calculation: given main GL, person code, account type, suffix map
     * entry, and instance, return a populated GlSubAccountDto.
     *
     * @param string $mainGl
     * @param string $personCode
     * @param string $accountType
     * @param GlSuffixMapDto $map
     * @param int $instance
     * @return GlSubAccountDto
     */
    public function calculate(string $mainGl, string $personCode, string $accountType, GlSuffixMapDto $map, int $instance): GlSubAccountDto
    {
        $suffix = $this->selectSuffix($map);
        $fullCode = $this->buildCode($mainGl, $personCode, $suffix, $instance);

        return new GlSubAccountDto([
            'mainGl'      => $mainGl,
            'personCode'  => $personCode,
            'accountType' => $accountType,
            'suffix'      => $suffix,
            'instance'    => $instance,
            'fullCode'    => $fullCode,
        ]);
    }

    /**
     * @return bool
     */
    public function isAllowAlpha(): bool
    {
        return $this->allowAlpha;
    }
}

/**
 * Contract for sub-account GL code resolution.
 *
 * Implemented by FA adapter modules (e.g. ksf_FA_Amortization, ksf_FA_Insurance)
 * where the suffix map and instance tracking tables are available.
 *
 * @since 1.0.0
 */
interface GlSubAccountInterface
{
    /**
     * Calculate the sub-account code for a main GL + person + account type.
     * Increments and persists the instance counter.
     *
     * @param string $mainGl
     * @param string $personCode
     * @param string $accountType
     * @return GlSubAccountDto
     * @throws \InvalidArgumentException when the account type has no suffix mapping
     * @throws \RuntimeException when the instance counter cannot be allocated
     */
    public function calculate(string $mainGl, string $personCode, string $accountType): GlSubAccountDto;

    /**
     * Reserve (peek) the next instance without persisting.
     *
     * @param string $mainGl
     * @param string $personCode
     * @param string $accountType
     * @return GlSubAccountDto
     */
    public function peek(string $mainGl, string $personCode, string $accountType): GlSubAccountDto;

    /**
     * List all suffix map entries, ordered by cradle-to-grave sort order.
     *
     * @return GlSuffixMapDto[]
     */
    public function listSuffixMap(): array;
}
