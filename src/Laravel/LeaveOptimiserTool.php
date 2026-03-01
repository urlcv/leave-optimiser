<?php

declare(strict_types=1);

namespace URLCV\LeaveOptimiser\Laravel;

use App\Tools\Contracts\ToolInterface;

class LeaveOptimiserTool implements ToolInterface
{
    public function slug(): string
    {
        return 'leave-optimiser';
    }

    public function name(): string
    {
        return 'Leave Optimiser';
    }

    public function summary(): string
    {
        return 'Get the most time off using the fewest annual leave days by bridging bank holidays and weekends.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Leave Optimiser

Find the best time to take annual leave and maximise your time off. The tool identifies "bridge" opportunities — workdays that, if taken as annual leave, connect a bank holiday to a weekend (or another bank holiday) and give you a much longer break.

### Supported regions
- **England & Wales**
- **Scotland** (includes 2nd January and St Andrew's Day)
- **Northern Ireland** (includes St Patrick's Day and Battle of the Boyne)
- **Republic of Ireland** (all Irish public holidays)

### How it works
1. Select your country and year
2. See the best opportunities ranked by efficiency (days off per day of leave)
3. Click "Use this" to add those days to your plan
4. Browse the calendar to fine-tune or add extra leave days

### Example
Christmas 2025 falls on a Thursday. Taking just **2 days AL** (Mon 22nd & Tue 23rd Dec) gives you **10 days off** in a row — a 5× return on your leave.
MD;
    }

    public function categories(): array
    {
        return ['productivity'];
    }

    public function tags(): array
    {
        return ['leave', 'holidays', 'planning', 'time-off', 'bank-holidays'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'leave-optimiser::leave-optimiser';
    }

    public function rateLimitPerMinute(): int
    {
        return 60;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 15;
    }
}
