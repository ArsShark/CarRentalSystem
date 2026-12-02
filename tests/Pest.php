<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class)->in('Feature', 'Unit');
uses(RefreshDatabase::class)->in('Feature');

function adminUser(): User
{
    return User::factory()->create(['role' => 'admin']);
}

function managerUser(): User
{
    return User::factory()->create(['role' => 'manager']);
}

function daysFromNow(int $days): string
{
    return now()->addDays($days)->toDateString();
}