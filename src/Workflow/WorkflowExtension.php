<?php

declare(strict_types=1);

namespace SiloKit\Workflow;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the workflow module: `$kit->extension('workflow')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class WorkflowExtension implements Extension
{
    public static function name(): string
    {
        return 'workflow';
    }
}
