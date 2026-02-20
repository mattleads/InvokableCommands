<?php

namespace App\EventListener;

use Symfony\Component\Console\Attribute\MapInput;
use App\Attribute\ValidateInput;
use Symfony\Component\Console\Event\ConsoleCommandEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Console\Exception\InvalidArgumentException;

#[AsEventListener(event: 'console.command')]
final readonly class ConsoleInputValidationListener
{
    public function __construct(
        private ValidatorInterface $validator
    ) {}

    public function onConsoleCommand(ConsoleCommandEvent $event): void
    {
        $command = $event->getCommand();
        if (!$command) {
            return;
        }

        $reflectionClass = new \ReflectionClass($command);
        if (!$reflectionClass->hasMethod('__invoke')) {
            return;
        }

        $method = $reflectionClass->getMethod('__invoke');
        foreach ($method->getParameters() as $parameter) {
            // Check if this parameter has the #[ValidateInput] decorator
            if (empty($parameter->getAttributes(ValidateInput::class))) {
                continue;
            }

            // Check if this parameter uses the MapInput attribute
            if ($mapInput = MapInput::tryFrom($parameter)) {
                // Resolve the DTO from the input
                $dto = $mapInput->resolveValue($event->getInput());

                // Run the validator on the DTO
                $violations = $this->validator->validate($dto);

                if (count($violations) > 0) {
                    $messages = [];
                    foreach ($violations as $violation) {
                        $messages[] = sprintf('%s: %s', $violation->getPropertyPath(), $violation->getMessage());
                    }

                    // Throw an InvalidArgumentException so Symfony Console renders it nicely
                    // and stops the command execution with a failure exit code.
                    throw new InvalidArgumentException(
                        "Validation failed for command input:
 - " . implode("
 - ", $messages)
                    );
                }
            }
        }
    }
}
