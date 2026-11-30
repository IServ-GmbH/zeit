<?php

declare(strict_types=1);

namespace IServ\Library\Zeit\Clock;

/**
 * Clock implementation for testing. Returns the *same* time for all calls!
 *
 * @api
 */
final class FixedClock implements Clock
{
    private \DateTimeImmutable $time;
    private \DateTimeImmutable $originalTime;

    private function __construct(\DateTimeImmutable $time)
    {
        $this->time = $time;
        $this->originalTime = clone $time;
    }

    /**
     * Creates a clock from the given DateTime
     */
    public static function fromDateTime(\DateTimeImmutable $time): self
    {
        return new self($time);
    }

    /**
     * Creates a clock from by parsing the given string as DateTime
     */
    public static function fromString(string $time): self
    {
        try {
            return new self(new \DateTimeImmutable($time));
        } catch (\Exception $e) {
            throw new \InvalidArgumentException('Could not create time from string!', previous: $e);
        }
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function now(): \DateTimeImmutable
    {
        return $this->time;
    }

    /**
     * {@inheritDoc}
     */
    #[\Override]
    public function usleep(int $microseconds): void
    {
        try {
            $this->time = $this->time->modify(sprintf('+%d microseconds', $microseconds));
        } catch (\DateMalformedStringException $exception) {
            throw new \RuntimeException(sprintf('Could not sleep for %dms!', $microseconds), previous: $exception);
        }
    }

    /**
     * Allows to reset the fixed clock to its initial value.
     */
    public function reset(): void
    {
        $this->time = clone $this->originalTime;
    }
}
