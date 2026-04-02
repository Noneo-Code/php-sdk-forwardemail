<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Account\AccountDto;
use Noneo\Sdk\ForwardEmail\Dto\Account\AliasAccountDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class AccountDtoTest extends TestCase
{
    #[Test]
    public function account_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => '683fb2e81cc5d449a0d4cd9d',
            'email' => 'user@example.com',
            'plan' => 'enhanced_protection',
            'display_name' => 'John Doe',
            'otp_enabled' => false,
            'max_quota_per_alias' => 10737418240,
            'api_token' => '15ac16ae-2178-4aa2-cb4d-5508abcd1234',
            'locale' => 'en',
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-02-20T08:15:00.000Z',
        ];

        $dto = AccountDto::fromArray($data);

        $this->assertInstanceOf(AccountDto::class, $dto);
        $this->assertSame('683fb2e81cc5d449a0d4cd9d', $dto->id);
        $this->assertSame('user@example.com', $dto->email);
        $this->assertSame('enhanced_protection', $dto->plan);
        $this->assertSame('John Doe', $dto->display_name);
        $this->assertFalse($dto->otp_enabled);
        $this->assertSame(10737418240, $dto->max_quota_per_alias);
        $this->assertSame('15ac16ae-2178-4aa2-cb4d-5508abcd1234', $dto->api_token);
        $this->assertSame('en', $dto->locale);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-02-20T08:15:00.000Z', $dto->updated_at);
    }

    #[Test]
    public function account_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => '683fb2e81cc5d449a0d4cd9d',
        ];

        $dto = AccountDto::fromArray($data);

        $this->assertSame('683fb2e81cc5d449a0d4cd9d', $dto->id);
        $this->assertNull($dto->email);
        $this->assertNull($dto->plan);
        $this->assertNull($dto->display_name);
        $this->assertNull($dto->otp_enabled);
        $this->assertNull($dto->max_quota_per_alias);
        $this->assertNull($dto->api_token);
        $this->assertNull($dto->locale);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
    }

    #[Test]
    public function alias_account_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => '683fb2e81cc5d449a0d4cd9e',
            'name' => 'user',
            'email' => 'user@example.com',
            'domain_id' => '683fb2e81cc5d449a0d4cd9f',
            'domain_name' => 'example.com',
            'storage_used' => 524288000,
            'storage_quota' => 10737418240,
            'has_imap' => true,
            'has_pgp' => false,
            'public_key' => '',
            'locale' => 'en',
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-02-20T08:15:00.000Z',
        ];

        $dto = AliasAccountDto::fromArray($data);

        $this->assertInstanceOf(AliasAccountDto::class, $dto);
        $this->assertSame('683fb2e81cc5d449a0d4cd9e', $dto->id);
        $this->assertSame('user', $dto->name);
        $this->assertSame('user@example.com', $dto->email);
        $this->assertSame('683fb2e81cc5d449a0d4cd9f', $dto->domain_id);
        $this->assertSame('example.com', $dto->domain_name);
        $this->assertSame(524288000, $dto->storage_used);
        $this->assertSame(10737418240, $dto->storage_quota);
        $this->assertTrue($dto->has_imap);
        $this->assertFalse($dto->has_pgp);
        $this->assertSame('', $dto->public_key);
        $this->assertSame('en', $dto->locale);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-02-20T08:15:00.000Z', $dto->updated_at);
    }

    #[Test]
    public function alias_account_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'id' => '683fb2e81cc5d449a0d4cd9e',
        ];

        $dto = AliasAccountDto::fromArray($data);

        $this->assertSame('683fb2e81cc5d449a0d4cd9e', $dto->id);
        $this->assertNull($dto->name);
        $this->assertNull($dto->email);
        $this->assertNull($dto->domain_id);
        $this->assertNull($dto->domain_name);
        $this->assertNull($dto->storage_used);
        $this->assertNull($dto->storage_quota);
        $this->assertNull($dto->has_imap);
        $this->assertNull($dto->has_pgp);
        $this->assertNull($dto->public_key);
        $this->assertNull($dto->locale);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
    }
}
