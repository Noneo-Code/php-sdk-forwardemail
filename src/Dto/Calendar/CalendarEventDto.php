<?php

declare(strict_types=1);

namespace Noneo\Sdk\ForwardEmail\Dto\Calendar;

class CalendarEventDto
{
    public function __construct(
        public string $id,
        public ?string $calendar_id = null,
        public ?string $ical = null,
        public ?string $summary = null,
        public ?string $description = null,
        public ?string $location = null,
        public ?string $start_date = null,
        public ?string $end_date = null,
        public ?string $uid = null,
        public ?string $status = null,
        public ?string $organizer = null,
        public ?string $deleted_at = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $object = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            calendar_id: isset($data['calendar_id']) ? $data['calendar_id'] : null,
            ical: isset($data['ical']) ? $data['ical'] : null,
            summary: isset($data['summary']) ? $data['summary'] : null,
            description: isset($data['description']) ? $data['description'] : null,
            location: isset($data['location']) ? $data['location'] : null,
            start_date: isset($data['start_date']) ? $data['start_date'] : null,
            end_date: isset($data['end_date']) ? $data['end_date'] : null,
            uid: isset($data['uid']) ? $data['uid'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            organizer: isset($data['organizer']) ? $data['organizer'] : null,
            deleted_at: isset($data['deleted_at']) ? $data['deleted_at'] : null,
            created_at: isset($data['created_at']) ? $data['created_at'] : null,
            updated_at: isset($data['updated_at']) ? $data['updated_at'] : null,
            object: isset($data['object']) ? $data['object'] : null,
        );
    }
}
