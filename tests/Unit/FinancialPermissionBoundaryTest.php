<?php
namespace Tests\Unit;

use App\Services\PermissionService;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class FinancialPermissionBoundaryTest extends TestCase
{
    public static function cases(): array
    {
        $cases = [];
        foreach (['supplier_payment', 'salary_advance_over_limit'] as $permission) {
            foreach (['ceo', 'manager', 'employee', 'finance', 'admin'] as $role) {
                foreach ([true, false] as $active) {
                    $cases[] = [$role, $active, $permission, $active && $role === 'ceo'];
                }
            }
        }
        $cases[] = ['ceo', true, 'unknown_permission', false];
        $cases[] = ['employee', false, 'salary_advance_within_limit', false];
        $cases[] = ['employee', false, 'technical_release', false];
        return $cases;
    }

    #[DataProvider('cases')]
    public function testRestrictedPermissions(string $role, bool $active, string $permission, bool $expected): void
    {
        $user = (object) ['id' => 1, 'role' => $role, 'active' => $active];
        self::assertSame($expected, (new PermissionService())->allows($user, $permission));
    }
}
