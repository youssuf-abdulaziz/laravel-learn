@props(['idea'])

<li {{ $attributes->merge([
    'class' => 'card relative bg-base-200 border border-base-300 shadow-sm transition duration-200 hover:border-primary/40 hover:shadow-lg hover:shadow-primary/20',
]) }} data-status="{{ $idea->status }}">
    <div class="card-body gap-3">
        <div class="flex items-start justify-between gap-2">
            <a href="/ideas/{{ $idea->id }}" class="card-title text-base font-medium after:absolute after:inset-0">
                {{ $idea->description }}
            </a>
            <a href="/ideas/{{ $idea->id }}/edit" class="btn btn-ghost btn-sm btn-square relative z-10 shrink-0"
                aria-label="Edit idea">
                <i class="bi bi-pencil-square"></i>
            </a>
        </div>

        <div class="card-actions items-center justify-end">
            <span @class([
                'badge badge-soft font-medium',
                'badge-success' => in_array($idea->status, ['completed']),
                'badge-warning' => in_array($idea->status, ['pending']),
            ])>{{ $idea->status }}</span>
        </div>
    </div>
</li>
