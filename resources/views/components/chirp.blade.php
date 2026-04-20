@props(['chirp'])

<div class="card bg-base-100 shadow">
    <div class="card-body">
        <div class="flex space-x-4">
            @if ($chirp->user)
                <div class="avatar">
                    <div class="size-10 rounded-full">
                        <img src="https://avatars.laravel.cloud/{{ urlencode($chirp->user->email) }}?vibe=ocean"
                            alt="{{ $chirp->user->name }}'s avatar" class="rounded-full" />
                    </div>
                </div>
            @else
                <div class="avatar placeholder">
                    <div class="size-10 rounded-full">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($chirp->user->name) }}"
                            alt="Anonymous User" class="rounded-full">
                    </div>
                </div>
            @endif
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-1">
                        <p class="text-sm font-semibold">
                            {{ $chirp->user->name }}
                        </p>
                        <span class="text-base-content/60">·</span>
                        <p class="text-sm text-base-content/60">
                            {{ $chirp->created_at->diffForHumans() }}
                        </p>
                        @if ($chirp->updated_at->gt($chirp->created_at->addSeconds(5)))
                            <span class="text-base-content/60">·</span>
                            <span class="text-sm text-base-content/60 italic">edited</span>
                        @endif
                    </div>
                    {{-- @if (auth()->check() && auth()->id() === $chirp->user_id)
                        <div class="flex gap-1">
                            <a href="/chirps/{{ $chirp->id }}/edit" class="btn btn-ghost btn-xs text-info">Edit</a>
                            <form action="/chirps/{{ $chirp->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-xs text-error"
                                    onclick="return confirm('Are you sure you want to delete this chirp?')">Delete</button>
                            </form>
                        </div>
                    @endif --}}
                    
                    @can('update', $chirp)
                        <div class="flex gap-1">
                            <a href="/chirps/{{ $chirp->id }}/edit" class="btn btn-ghost btn-xs text-info">Edit</a>
                            <form action="/chirps/{{ $chirp->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost btn-xs text-error"
                                    onclick="return confirm('Are you sure you want to delete this chirp?')">Delete</button>
                            </form>
                        </div>
                    @endcan
                </div>


                <div class="mt-1">
                    {{ $chirp->message }}
                </div>

            </div>
        </div>

    </div>

</div>
