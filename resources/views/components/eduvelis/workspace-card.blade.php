@props(['title','description','role','icon'=>'building','tone'=>'indigo','action'=>'Open workspace','url'])
<a href="{{ $url }}" class="ws-card ws-card--{{ $tone === 'blue' ? 'blue' : 'indigo' }}">
    <span class="ws-card-top"><span class="ws-icon"><x-eduvelis.icon :name="$icon" /></span><x-eduvelis.icon name="chevron" /></span>
    <h2>{{ $title }}</h2>
    <span class="ws-role">{{ $role }}</span>
    <p>{{ $description }}</p>
    <span class="ws-action">{{ $action }} <x-eduvelis.icon name="chevron" /></span>
</a>
