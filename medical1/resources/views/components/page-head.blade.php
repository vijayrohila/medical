@props(['icon', 'title'])
<div class="pagehead">
    <span class="pageicon"><x-icon :name="$icon"/></span>
    <div>
        <h1>{{ $title }}</h1>
        <p>{{ $slot }}</p>
    </div>
</div>
