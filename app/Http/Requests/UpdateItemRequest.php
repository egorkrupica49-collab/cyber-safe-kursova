<?php

namespace App\Http\Requests;

use Illuminate\Support\Carbon;

class UpdateItemRequest extends StoreItemRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $item = $this->route('item');

        $startsAt = ['required', 'date'];
        if (! $this->sameMoment($this->input('starts_at'), $item->starts_at)) {
            $startsAt[] = 'after:now';
        }
        $rules['starts_at'] = $startsAt;

        $minCapacity = max(1, $item->activeApplications()->count());
        $rules['capacity'] = ['required', 'integer', 'min:'.$minCapacity, 'max:10000'];

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'starts_at.after' => 'Нова дата початку повинна бути в майбутньому.',
            'capacity.min' => 'Кількість місць не може бути меншою за кількість активних заявок (:min).',
        ]);
    }

    private function sameMoment(?string $value, ?Carbon $current): bool
    {
        if (! $value || ! $current) {
            return false;
        }

        try {
            return Carbon::parse($value)->format('Y-m-d H:i') === $current->format('Y-m-d H:i');
        } catch (\Throwable) {
            return false;
        }
    }
}
