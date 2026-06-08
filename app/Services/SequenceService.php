<?php
class SequenceService
{
    public function generate(
        string $prefix,
        int $id
    ): string

    {
        return sprintf(
            '%s-%08d',
            $prefix,
            $id
        );

    }
}
