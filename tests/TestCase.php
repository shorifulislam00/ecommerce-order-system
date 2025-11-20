<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function createUser(string $role = 'customer', array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
        ], $attributes));
    }

    protected function createAdminUser(array $attributes = []): User
    {
        return $this->createUser('admin', $attributes);
    }

    protected function createVendorUser(array $attributes = []): User
    {
        return $this->createUser('vendor', $attributes);
    }

    protected function createCustomerUser(array $attributes = []): User
    {
        return $this->createUser('customer', $attributes);
    }

    protected function actingAsUser(User $user): self
    {
        return $this->actingAs($user, 'api');
    }
}