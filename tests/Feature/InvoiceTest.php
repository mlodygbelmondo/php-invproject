<?php

use App\Enums\InvoiceStatusEnum;
use App\Enums\InvoiceTypeEnum;
use App\Models\Config;
use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\User;

beforeEach(function () {});

test('set invoice type to session and redirect to create', function () {
    $user = User::factory()->create();

    @unlink(base_path('dbs/tenant_testing.sqlite'));
    $tenant = \App\Models\Tenant::create(['id' => 'testing', 'email' => 'test@test.test']);
    $tenant->createDomain('localhost');
    tenancy()->initialize($tenant);

    $config = \App\Models\Config::factory()->create();

    /**
     * \Tests\TestCase $this
     */
    $response = $this->actingAs($user)
        ->get('/invoices/create/'.InvoiceTypeEnum::Debit->value);

    $response->assertStatus(302);
    $response->assertRedirect('/invoices/create');
    $response->assertSessionHas('invoice.type', InvoiceTypeEnum::Debit->value);

    tenancy()->end();
});

test('mark invoice as paid', function () {
    $user = User::factory()->create();

    @unlink(base_path('dbs/tenant_paid_testing.sqlite'));
    $tenant = Tenant::create(['id' => 'paid_testing', 'email' => 'paid@test.test']);
    $tenant->createDomain('localhost');
    tenancy()->initialize($tenant);

    Config::factory()->create();

    $invoice = Invoice::query()->create([
        'invoice_number' => '1',
        'invoice_series' => 'SFS',
        'invoice_currency' => 'EUR',
        'document_date' => now()->toDateString(),
        'paid' => false,
        'status' => InvoiceStatusEnum::Unpaid->value,
    ]);

    $response = $this->actingAs($user)
        ->patch(route('invoices.mark-paid', $invoice));

    $response->assertRedirect('/invoices');

    $invoice->refresh();

    expect($invoice->paid)->toBeTrue();
    expect($invoice->status)->toBe(InvoiceStatusEnum::Paid->value);

    tenancy()->end();
});
