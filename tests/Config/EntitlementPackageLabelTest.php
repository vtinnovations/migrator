<?php

/*
 * Contao Migrator
 *
 * Package: vtinnovations/migrator
 * Copyright: V&T Innovations Team
 * Licence: LGPL-3.0-or-later
 * Website: https://www.v-t.one
 */

declare(strict_types=1);

namespace Vtinnovations\Migrator\Tests\Config;

use PHPUnit\Framework\TestCase;
use Vtinnovations\Migrator\Config\EntitlementModelPolicy;
use Vtinnovations\Migrator\Config\EntitlementState;
use Vtinnovations\Migrator\Tests\TestKit;

/**
 * The package value in the licence section: exactly one of Free, Pro, Demo — never a term length,
 * never a raw wire string, never an inference.
 *
 * A demo is a time-limited Pro, not a separate tier: it signs `license_package: pro` and keeps the
 * full Pro grant. The signed `license_is_demo` marker is the ONLY thing that tells the two apart,
 * so these tests drive the real policy end to end rather than constructing states by hand.
 */
final class EntitlementPackageLabelTest extends TestCase
{
    use TestKit;

    private EntitlementModelPolicy $policy;

    private const NOW = 1800000000;

    protected function setUp(): void
    {
        $this->policy = new EntitlementModelPolicy();
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function labelFor(array $overrides): string
    {
        return $this->stateFor($overrides)->packageLabelKey();
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function stateFor(array $overrides): EntitlementState
    {
        return $this->policy->evaluate(
            $this->record(['license_expires_at' => self::NOW + 86400] + $overrides),
            self::NOW,
            'example.com',
        );
    }

    public function testDemoFlagOnAProPackageShowsDemo(): void
    {
        self::assertSame(
            EntitlementState::LABEL_DEMO,
            $this->labelFor(['license_package' => 'pro', 'license_is_demo' => true]),
            'the flag is the only thing distinguishing a demo from a Pro',
        );
    }

    public function testProWithoutTheFlagShowsPro(): void
    {
        self::assertSame(EntitlementState::LABEL_PRO, $this->labelFor(['license_package' => 'pro']));
    }

    public function testFreeWithoutTheFlagShowsFree(): void
    {
        self::assertSame(EntitlementState::LABEL_FREE, $this->labelFor(['license_package' => 'free']));
    }

    /**
     * `trial` is this bundle's own older vocabulary for a time-limited Pro — the same thing the
     * server now marks with the flag.
     */
    public function testTrialPackageWithoutTheFlagShowsDemo(): void
    {
        self::assertSame(EntitlementState::LABEL_DEMO, $this->labelFor(['license_package' => 'trial']));
    }

    /**
     * A lapsed Pro re-issued as the free tier is Free, never Demo. The server drops the flag on a
     * free fallback, and the policy rewrites the package to `free`.
     */
    public function testFreeFallbackShowsFreeNotDemo(): void
    {
        $state = $this->policy->evaluate(
            $this->record([
                'license_package' => 'pro',
                'license_expires_at' => self::NOW - 1,
                'free_available' => true,
            ]),
            self::NOW,
            'example.com',
        );

        self::assertSame(EntitlementState::STATUS_PRO_FREE_FALLBACK, $state->status);
        self::assertTrue($state->isLicensed());
        self::assertFalse($state->isDemo);
        self::assertSame(EntitlementState::LABEL_FREE, $state->packageLabelKey());
    }

    /**
     * Even when the expired Pro itself carried the marker, the fallback it drops to is Free: the
     * demo marker must not survive into a state that is no longer that licence.
     */
    public function testFreeFallbackFromAFlaggedLicenceStillShowsFree(): void
    {
        $state = $this->policy->evaluate(
            $this->record([
                'license_package' => 'pro',
                'license_is_demo' => true,
                'license_expires_at' => self::NOW - 1,
                'free_available' => true,
            ]),
            self::NOW,
            'example.com',
        );

        self::assertFalse($state->isDemo);
        self::assertSame(EntitlementState::LABEL_FREE, $state->packageLabelKey());
    }

    /**
     * The term is not the package. A lifetime Pro is "Pro"; the expiry row carries the lifetime
     * wording.
     */
    public function testLifetimeProShowsProNotLifetime(): void
    {
        $state = $this->stateFor([
            'license_package' => 'pro',
            'license_lifetime' => true,
            'license_expires_at' => null,
        ]);

        self::assertTrue($state->lifetime);
        self::assertSame(EntitlementState::LABEL_PRO, $state->packageLabelKey());
    }

    /**
     * Absent means "not a demo", permanently. A missing, null or non-boolean value is false — and
     * must never make the evaluation error or reject the payload.
     */
    public function testNonBooleanOrMissingFlagFallsBackToThePackage(): void
    {
        foreach ([false, null, 'yes', 'true', 1, 0, [], ['x']] as $i => $value) {
            $state = $this->stateFor(['license_package' => 'pro', 'license_is_demo' => $value]);

            self::assertTrue($state->isLicensed(), 'case '.$i.' must not be rejected');
            self::assertFalse($state->isDemo, 'case '.$i.' must not read as a demo');
            self::assertSame(EntitlementState::LABEL_PRO, $state->packageLabelKey(), 'case '.$i);
        }
    }

    /**
     * A payload predating the field behaves exactly as it does today — same status, same grants,
     * same label as the identical payload evaluated before the field existed.
     */
    public function testPayloadWithNoDemoKeyAtAllIsUnchanged(): void
    {
        $document = $this->document(['license_package' => 'pro', 'license_expires_at' => self::NOW + 86400]);
        self::assertArrayNotHasKey('license_is_demo', $document);

        $state = $this->stateFor(['license_package' => 'pro']);

        self::assertSame(EntitlementState::STATUS_PRO, $state->status);
        self::assertFalse($state->isDemo);
        self::assertSame(EntitlementState::LABEL_PRO, $state->packageLabelKey());
        self::assertTrue($state->allows(EntitlementState::CAP_ARCHIVE));
        self::assertTrue($state->allows(EntitlementState::CAP_DIRECT));
    }

    /**
     * The label is display-only. A demo keeps the full Pro grant it was signed with — labelling it
     * must not subtract a capability.
     */
    public function testDemoLabelDoesNotChangeWhatIsGranted(): void
    {
        $demo = $this->stateFor(['license_package' => 'pro', 'license_is_demo' => true]);
        $pro = $this->stateFor(['license_package' => 'pro']);

        self::assertSame($pro->capabilities, $demo->capabilities);
        self::assertSame($pro->status, $demo->status);
        self::assertTrue($demo->allows(EntitlementState::CAP_DIRECT));
    }

    /**
     * Only the marker or an explicit demo string. Never the term length, the lifetime flag, the
     * nearness of the expiry, a feature name, or the free-fallback flag.
     */
    public function testDemoIsNeverInferredFromAnythingElse(): void
    {
        $neverDemo = [
            'expiring tomorrow' => ['license_expires_at' => self::NOW + 86400],
            'expiring in an hour' => ['license_expires_at' => self::NOW + 3600],
            'five-day term' => ['license_starts_at' => self::NOW, 'license_expires_at' => self::NOW + (5 * 86400)],
            'lifetime' => ['license_lifetime' => true, 'license_expires_at' => null],
            'free_available' => ['free_available' => true],
            'no free_available' => ['free_available' => false],
            'feature named demo' => ['license_features' => ['demo', 'transfer.direct']],
        ];

        foreach ($neverDemo as $case => $overrides) {
            $state = $this->stateFor(['license_package' => 'pro'] + $overrides);

            self::assertFalse($state->isDemo, $case.' must not read as a demo');
            self::assertSame(EntitlementState::LABEL_PRO, $state->packageLabelKey(), $case);
        }
    }

    /**
     * Three outcomes and nothing else. An unknown tier shows the row's em-dash placeholder rather
     * than a guessed name — and cannot reach the render site anyway, since the model allowlist
     * refuses it first.
     */
    public function testUnknownPackageResolvesToNoLabel(): void
    {
        foreach (['enterprise', 'yearly', 'lifetime', 'perpetual', 'subscription', 'PRO', ''] as $package) {
            $state = $this->policy->evaluate(
                $this->record(['license_package' => $package, 'license_expires_at' => self::NOW + 86400]),
                self::NOW,
                'example.com',
            );

            self::assertSame(EntitlementState::STATUS_INVALID, $state->status, $package);
            self::assertSame('', $state->packageLabelKey(), $package);
        }
    }

    /**
     * Every key the resolver can return must exist as a value in every catalog this bundle ships.
     */
    public function testEveryLabelKeyIsTranslatedInEveryLocale(): void
    {
        $keys = [EntitlementState::LABEL_FREE, EntitlementState::LABEL_PRO, EntitlementState::LABEL_DEMO];

        foreach (['en', 'de'] as $language) {
            $file = \dirname(__DIR__, 2).'/contao/languages/'.$language.'/tcmig.php';
            self::assertFileExists($file);

            $GLOBALS['TL_LANG']['tcmig'] = [];
            include $file;
            $catalog = $GLOBALS['TL_LANG']['tcmig'];
            $GLOBALS['TL_LANG']['tcmig'] = [];

            foreach ($keys as $key) {
                self::assertArrayHasKey($key, $catalog, $language.'.'.$key);
                self::assertNotSame('', trim((string) $catalog[$key]), $language.'.'.$key.' is empty');
            }
        }
    }

    /**
     * The row must render the translated word as written. strtoupper() mangles non-ASCII locales
     * and reads as shouting in German.
     */
    public function testTheRenderSiteDoesNotUppercaseThePackage(): void
    {
        $summary = (string) file_get_contents(\dirname(__DIR__, 2).'/src/BackendModule/EntitlementSummary.php');

        // Matches a CALL, not the word — the method docblock explains why the call is gone.
        self::assertDoesNotMatchRegularExpression('/strtoupper\s*\(/', $summary);
        self::assertStringContainsString("\$this->t('panel_package').': '.\$this->packageLabel(\$state)", $summary);
    }
}
