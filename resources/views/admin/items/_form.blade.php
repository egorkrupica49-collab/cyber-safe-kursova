@csrf

@if ($errors->any())
    <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <p class="font-semibold">Форму заповнено з помилками:</p>
        <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="label">Назва *</label>
        <input type="text" id="title" name="title" value="{{ old('title', $item->title) }}" class="field @error('title') border-rose-500 @enderror">
        @error('title') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Опис *</label>
        <textarea id="description" name="description" rows="6" class="field @error('description') border-rose-500 @enderror">{{ old('description', $item->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="label">Категорія *</label>
        <select id="category_id" name="category_id" class="field @error('category_id') border-rose-500 @enderror">
            <option value="">— оберіть —</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="label">Статус *</label>
        <select id="status" name="status" class="field">
            @foreach (\App\Models\Item::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $item->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="starts_at" class="label">Дата і час початку *</label>
        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $item->starts_at?->format('Y-m-d\TH:i')) }}" class="field @error('starts_at') border-rose-500 @enderror">
        @error('starts_at') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ends_at" class="label">Дата і час завершення *</label>
        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $item->ends_at?->format('Y-m-d\TH:i')) }}" class="field @error('ends_at') border-rose-500 @enderror">
        @error('ends_at') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="capacity" class="label">Кількість місць *</label>
        <input type="number" id="capacity" name="capacity" min="1" max="10000" value="{{ old('capacity', $item->capacity) }}" class="field @error('capacity') border-rose-500 @enderror">
        @error('capacity') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="label">Зображення (JPEG, PNG, WebP, до 2 МБ)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="field" data-image-input>
        @error('image') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        <img src="{{ $item->imageUrl() }}" alt="" class="mt-3 h-28 rounded-lg object-cover {{ $item->imageUrl() ? '' : 'hidden' }}" data-image-preview>
    </div>
</div>

<div class="mt-8 flex gap-3">
    <button type="submit" class="btn btn-primary">{{ $submit }}</button>
    <a href="{{ route('admin.items.index') }}" class="btn btn-secondary">Скасувати</a>
</div>
