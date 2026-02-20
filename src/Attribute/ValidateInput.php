<?php

namespace App\Attribute;

/**
 * Decorates a parameter mapped with #[MapInput] to trigger automatic validation.
 */
#[\Attribute(\Attribute::TARGET_PARAMETER)]
class ValidateInput
{
}
