<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Tests\Dto;

use Noneo\Sdk\ForwardEmail\Dto\Domain\DomainDto;
use Noneo\Sdk\ForwardEmail\Dto\Domain\InviteDto;
use Noneo\Sdk\ForwardEmail\Dto\Domain\MemberDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DomainDtoTest extends TestCase
{
    #[Test]
    public function domain_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'name' => 'example.com',
            'id' => '683f1172c4bad2524410b857',
            'plan' => 'team',
            'has_smtp' => true,
            'has_mx_record' => true,
            'has_txt_record' => true,
            'has_dkim_record' => true,
            'has_return_path_record' => true,
            'has_dmarc_record' => true,
            'has_catchall' => true,
            'has_regex' => false,
            'has_recipient_verification' => false,
            'has_custom_verification' => false,
            'has_delivery_logs' => false,
            'has_custom_s3' => false,
            'require_tls_inbound' => false,
            'retention_days' => 0,
            'smtp_port' => '25',
            'max_recipients_per_alias' => 10,
            'allowlist' => [],
            'denylist' => [],
            'verification_record' => 'kcjg6vrO8Q',
            'storage_used' => 0,
            'storage_quota' => 10737418240,
            'created_at' => '2024-01-15T10:30:00.000Z',
            'updated_at' => '2024-01-15T10:30:00.254Z',
            'link' => 'https://forwardemail.net/my-account/domains/example.com',
        ];

        $dto = DomainDto::fromArray($data);

        $this->assertInstanceOf(DomainDto::class, $dto);
        $this->assertSame('example.com', $dto->name);
        $this->assertSame('683f1172c4bad2524410b857', $dto->id);
        $this->assertSame('team', $dto->plan);
        $this->assertTrue($dto->has_smtp);
        $this->assertTrue($dto->has_mx_record);
        $this->assertTrue($dto->has_txt_record);
        $this->assertTrue($dto->has_dkim_record);
        $this->assertTrue($dto->has_return_path_record);
        $this->assertTrue($dto->has_dmarc_record);
        $this->assertTrue($dto->has_catchall);
        $this->assertFalse($dto->has_regex);
        $this->assertFalse($dto->has_recipient_verification);
        $this->assertFalse($dto->has_custom_verification);
        $this->assertFalse($dto->has_delivery_logs);
        $this->assertFalse($dto->has_custom_s3);
        $this->assertFalse($dto->require_tls_inbound);
        $this->assertSame(0, $dto->retention_days);
        $this->assertSame('25', $dto->smtp_port);
        $this->assertSame(10, $dto->max_recipients_per_alias);
        $this->assertSame([], $dto->allowlist);
        $this->assertSame([], $dto->denylist);
        $this->assertSame('kcjg6vrO8Q', $dto->verification_record);
        $this->assertSame(0, $dto->storage_used);
        $this->assertSame(10737418240, $dto->storage_quota);
        $this->assertSame('2024-01-15T10:30:00.000Z', $dto->created_at);
        $this->assertSame('2024-01-15T10:30:00.254Z', $dto->updated_at);
        $this->assertSame('https://forwardemail.net/my-account/domains/example.com', $dto->link);
    }

    #[Test]
    public function domain_dto_from_array_handles_missing_optional_fields(): void
    {
        $data = [
            'name' => 'example.com',
            'id' => '683f1172c4bad2524410b857',
        ];

        $dto = DomainDto::fromArray($data);

        $this->assertSame('example.com', $dto->name);
        $this->assertSame('683f1172c4bad2524410b857', $dto->id);
        $this->assertNull($dto->plan);
        $this->assertNull($dto->has_smtp);
        $this->assertNull($dto->has_mx_record);
        $this->assertNull($dto->has_txt_record);
        $this->assertNull($dto->has_dkim_record);
        $this->assertNull($dto->has_return_path_record);
        $this->assertNull($dto->has_dmarc_record);
        $this->assertNull($dto->has_catchall);
        $this->assertNull($dto->has_regex);
        $this->assertNull($dto->has_recipient_verification);
        $this->assertNull($dto->has_custom_verification);
        $this->assertNull($dto->has_delivery_logs);
        $this->assertNull($dto->has_custom_s3);
        $this->assertNull($dto->s3_endpoint);
        $this->assertNull($dto->s3_region);
        $this->assertNull($dto->s3_bucket);
        $this->assertNull($dto->require_tls_inbound);
        $this->assertNull($dto->retention_days);
        $this->assertNull($dto->smtp_port);
        $this->assertNull($dto->max_recipients_per_alias);
        $this->assertNull($dto->allowlist);
        $this->assertNull($dto->denylist);
        $this->assertNull($dto->verification_record);
        $this->assertNull($dto->storage_used);
        $this->assertNull($dto->storage_quota);
        $this->assertNull($dto->created_at);
        $this->assertNull($dto->updated_at);
        $this->assertNull($dto->link);
    }

    #[Test]
    public function member_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'id' => 'member_001',
            'email' => 'teammember@example.com',
            'role' => 'admin',
        ];

        $dto = MemberDto::fromArray($data);

        $this->assertInstanceOf(MemberDto::class, $dto);
        $this->assertSame('member_001', $dto->id);
        $this->assertSame('teammember@example.com', $dto->email);
        $this->assertSame('admin', $dto->role);
    }

    #[Test]
    public function invite_dto_from_array_maps_all_properties(): void
    {
        $data = [
            'email' => 'invitee@example.com',
        ];

        $dto = InviteDto::fromArray($data);

        $this->assertInstanceOf(InviteDto::class, $dto);
        $this->assertSame('invitee@example.com', $dto->email);
    }
}
