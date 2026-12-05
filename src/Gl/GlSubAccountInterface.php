<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\Common\Gl;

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
     * @return \Ksfraser\FrontAccounting\Common\Gl\GlSubAccountDto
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
     * @return \Ksfraser\FrontAccounting\Common\Gl\GlSubAccountDto
     */
    public function peek(string $mainGl, string $personCode, string $accountType): GlSubAccountDto;

    /**
     * List all suffix map entries, ordered by cradle-to-grave sort order.
     *
     * @return \Ksfraser\FrontAccounting\Common\Gl\GlSuffixMapDto[]
     */
    public function listSuffixMap(): array;
}
