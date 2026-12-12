<?php

namespace Lucinda\UnitTest\Exceptions;

/**
 * Reports inaccessible fixtures or failed test infrastructure setup.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class FixtureException extends \RuntimeException
{
}
