<div class="folder-nav-item">
    <a class="{{ request()->routeIs('folders.show') && request()->route('folder')?->is($folder) ? 'active' : '' }}" href="{{ route('folders.show', $folder) }}">
        <span class="folder-nav-icon">{{ $level === 0 ? ($folder->slug === 'surat-masuk' ? '⇥' : '⇤') : '▸' }}</span>
        <span>{{ $folder->name }}</span>
        @if($folder->documents_count ?? false)<em>{{ $folder->documents_count }}</em>@endif
    </a>
    @if($folder->relationLoaded('childrenRecursive') && $folder->childrenRecursive->isNotEmpty())
        <div class="folder-nav-children">
            @foreach($folder->childrenRecursive as $child)
                @include('layouts.partials.folder-nav-item', ['folder' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
